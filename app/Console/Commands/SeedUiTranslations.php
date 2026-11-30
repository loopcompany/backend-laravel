<?php

namespace App\Console\Commands;

use App\Services\LocalizationCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SeedUiTranslations extends Command
{
    protected $signature = 'localization:seed-ui';

    protected $description = 'Register shipped UI keys and fill missing translations without overwriting admin edits';

    public function handle(LocalizationCatalog $catalog): int
    {
        $keys = $this->read('ui-keys.json');
        $copy = $this->read('ui-copy.json');
        $automatic = $this->read('ui-translations.json');
        $landing = $this->read('website-landing.json');
        $locales = $landing['locales'];
        $rows = $this->read('seed.json');
        $candidates = [];
        $english = [];
        $original = [];

        foreach ($rows as $row) {
            $source = $row['source_fa'];
            $key = $row['message_key'];
            $candidates[$row['scope']][$key] = $source;
            $translation = $row['translations_data']['en'] ?? null;
            if (is_string($translation) && $translation !== '' && $translation !== $source) {
                $original[$row['scope']][$key] = $translation;
                $english[$source][$translation] = true;
            }
        }
        foreach ($keys as $scope => $messages) {
            foreach ($messages as $message) {
                $candidates[$scope][$message] ??= $message;
            }
        }

        $changes = DB::transaction(function () use ($catalog, $candidates, $copy, $automatic, $landing, $locales, $original, $english) {
            $changes = 0;
            foreach ($candidates as $scope => $messages) {
                $existing = DB::table('localization_messages')->where('scope', $scope)
                    ->lockForUpdate()->get()->keyBy('key_hash');
                foreach ($messages as $key => $source) {
                    $key = (string) $key;
                    $hash = hash('sha256', $key);
                    $row = $existing->get($hash);
                    $saved = $row ? json_decode($row->translations ?? '[]', true, flags: JSON_THROW_ON_ERROR) : [];
                    $current = $saved;
                    $known = $copy[$source] ?? $landing['messages'][$source] ?? null;
                    $available = $known ? array_combine($locales, $known) : [];
                    $englishValue = $original[$scope][$key] ?? (count($english[$source] ?? []) === 1
                        ? (string) array_key_first($english[$source]) : null);
                    $available['en'] ??= $englishValue;
                    $available = array_filter($available) + ($automatic[$source] ?? []);
                    foreach ($available as $locale => $value) {
                        if (is_string($value) && $value !== '' && ($current[$locale] ?? '') === '') {
                            try {
                                $catalog->validateMessage($row->source_fa ?? $source, [$locale => $value]);
                                $current[$locale] = $value;
                            } catch (ValidationException) {
                                // An edited base message may require placeholders absent from a shipped suggestion.
                            }
                        }
                    }
                    if ($row && $current === $saved) {
                        continue;
                    }
                    $attributes = ['translations' => json_encode($current, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'updated_at' => now()];
                    if ($row) {
                        DB::table('localization_messages')->where('id', $row->id)->update($attributes);
                    } else {
                        DB::table('localization_messages')->insert($attributes + [
                            'scope' => $scope, 'key_hash' => $hash, 'message_key' => $key,
                            'source_fa' => $source, 'created_at' => now(),
                        ]);
                    }
                    $changes++;
                }
            }
            if ($changes) {
                $catalog->touch();
            }
            return $changes;
        });
        $this->info("UI catalog rows added or filled: {$changes}.");

        return self::SUCCESS;
    }

    private function read(string $name): array
    {
        return json_decode(file_get_contents(resource_path('localization/'.$name)), true, flags: JSON_THROW_ON_ERROR);
    }
}
