<?php

namespace App\Console\Commands;

use App\Services\LocalizationCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FillMissingTranslations extends Command
{
    protected $signature = 'localization:fill-missing {file} {--check : Validate and report without writing}';

    protected $description = 'Fill empty translation cells and register new keys without replacing existing values';

    public function handle(LocalizationCatalog $catalog): int
    {
        $package = json_decode(file_get_contents($this->argument('file')), true, flags: JSON_THROW_ON_ERROR);
        $enabled = array_diff(array_column($catalog->languages(), 'code'), ['fa']);
        $check = (bool) $this->option('check');

        [$created, $filled, $stale] = DB::transaction(function () use ($catalog, $package, $enabled, $check) {
            $created = $filled = $stale = 0;
            foreach ($package['entries'] as $entry) {
                ['scope' => $scope, 'key' => $key, 'source' => $source, 'translations' => $translations] = $entry;
                if (!isset(LocalizationCatalog::SCOPES[$scope]) || !is_string($key) || !is_string($source)
                    || trim($key) === '' || trim($source) === '' || mb_strlen($key) > 1500) {
                    throw new InvalidArgumentException('Invalid localization entry.');
                }

                $hash = hash('sha256', $key);
                $query = DB::table('localization_messages')->where(['scope' => $scope, 'key_hash' => $hash]);
                $row = ($check ? $query : $query->lockForUpdate())->first();
                if (($row && trim($row->source_fa) !== $source) || !$this->cmsSourceMatches($entry)) {
                    $stale++;
                    continue;
                }

                $saved = $row ? json_decode($row->translations ?? '[]', true, flags: JSON_THROW_ON_ERROR) : [];
                $changes = [];
                foreach ($translations as $locale => $value) {
                    if (!in_array($locale, $enabled, true) || !is_string($value) || trim($value) === ''
                        || trim((string) ($saved[$locale] ?? '')) !== '') {
                        continue;
                    }
                    $changes[$locale] = $value;
                }

                $catalog->validateMessage($source, $changes);
                if ($changes === [] && $row) {
                    continue;
                }

                $filled += count($changes);
                $created += (int) !$row;
                if ($check) {
                    continue;
                }

                $now = now();
                $attributes = [
                    'translations' => json_encode(array_replace($saved, $changes), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'updated_at' => $now,
                ];
                if ($row) {
                    $query->update($attributes);
                } else {
                    DB::table('localization_messages')->insert($attributes + [
                        'scope' => $scope, 'key_hash' => $hash, 'message_key' => $key,
                        'source_fa' => $source, 'created_at' => $now,
                    ]);
                }
            }

            if (!$check && ($created || $filled)) {
                $catalog->touch();
            }

            return [$created, $filled, $stale];
        });

        $this->info(json_encode(['new_keys' => $created, 'filled_cells' => $filled, 'stale_sources' => $stale, 'check_only' => $check]));

        return self::SUCCESS;
    }

    private function cmsSourceMatches(array $entry): bool
    {
        if (!isset($entry['cms_sha256'])) {
            return true;
        }

        $fields = [
            'abouts' => ['title', 'des'],
            'blogs' => ['title', 'short_des', 'des', 'seo_title', 'meta_description'],
            'faqs' => ['title', 'description'],
            'privacies' => ['title', 'description'],
            'terms' => ['title', 'description'],
            'organization_terms' => ['title', 'description'],
            'warranties' => ['title', 'description'],
            'warranty_categories' => ['title', 'description'],
        ];
        if ($entry['scope'] !== 'website' || !preg_match('/^content\.website\.([a-z_]+)\.(\d+)\.([a-z_]+)$/D', $entry['key'], $matches)
            || !in_array($matches[3], $fields[$matches[1]] ?? [], true)) {
            throw new InvalidArgumentException('Invalid CMS key.');
        }
        [, $table, $id, $column] = $matches;
        $actual = DB::table($table)->where('id', $id)->value($column);

        return is_string($actual) && hash('sha256', $actual) === $entry['cms_sha256'];
    }
}
