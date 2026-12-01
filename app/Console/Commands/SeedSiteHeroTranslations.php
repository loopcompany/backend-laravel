<?php

namespace App\Console\Commands;

use App\Services\LocalizationCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/*
 * Employer request (2026-11-30): the words of every site page header must be registered in the
 * admin translation panel, with translations for the current languages.
 *
 * `localization:seed` only inserts MISSING keys (it never touches a row that already exists), so
 * it cannot fill translations for a key that is already in the panel with an empty cell. This
 * command registers the header keys and then fills every EMPTY translation cell from
 * resources/localization/site-heroes.php. A cell the employer already filled in the panel is
 * never overwritten, so admin edits always win over the shipped text.
 */
class SeedSiteHeroTranslations extends Command
{
    protected $signature = 'localization:seed-site-heroes {--force : also replace translations the admin already filled}';

    protected $description = 'Register site header texts in the translation panel and fill their empty translation cells';

    public function handle(LocalizationCatalog $catalog): int
    {
        $rows = require resource_path('localization/site-heroes.php');
        $languages = $catalog->languages();
        $codes = array_column($languages, 'code');
        $force = (bool) $this->option('force');
        $now = now();

        [$created, $filled, $kept, $inactive] = DB::transaction(function () use ($rows, $codes, $force, $now) {
            $created = $filled = $kept = $inactive = 0;
            foreach ($rows as $row) {
                $key = (string) $row['key'];
                $keyHash = hash('sha256', $key);
                $existing = DB::table('localization_messages')->where('scope', 'website')->where('key_hash', $keyHash)->first();
                if (!$existing) {
                    $translations = [];
                    foreach (array_diff($codes, ['fa']) as $code) {
                        if (!empty($row[$code]) && $code !== 'en') {
                            $translations[$code] = $row[$code];
                        }
                    }
                    // "en" is the Latin transcription of brand eyebrows as well as a translation;
                    // keep it identical to the source when the source is already Latin (e.g. "LOOP").
                    if (in_array('en', $codes, true) && !empty($row['en'])) {
                        $translations['en'] = $row['en'];
                    }
                    DB::table('localization_messages')->insert([
                        'scope' => 'website', 'message_key' => $key, 'key_hash' => $keyHash,
                        'source_fa' => $key, 'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                    $created++;
                    continue;
                }

                $translations = json_decode($existing->translations ?? '[]', true) ?: [];
                $rowFilled = 0;
                foreach (array_diff($codes, ['fa']) as $code) {
                    if (empty($row[$code])) {
                        continue;
                    }
                    if (array_key_exists($code, $translations) && $translations[$code] !== '' && $translations[$code] !== null) {
                        if (!$force) {
                            $kept++;
                            continue;
                        }
                    }
                    $translations[$code] = $row[$code];
                    $rowFilled++;
                }
                if ($rowFilled > 0) {
                    DB::table('localization_messages')->where('scope', 'website')->where('key_hash', $keyHash)
                        ->update(['translations' => json_encode($translations, JSON_UNESCAPED_UNICODE), 'updated_at' => $now]);
                    $filled += $rowFilled;
                }
                $inactive++;
            }
            return [$created, $filled, $kept, $inactive];
        });

        if ($created + $filled > 0) {
            $catalog->touch();
        }

        $this->info("Site header texts: {$created} new key(s), {$filled} translation cell(s) filled, {$kept} admin translation(s) kept.");
        $this->line('Languages: '.implode(', ', $codes).'.');

        return self::SUCCESS;
    }
}
