<?php

namespace App\Console\Commands;

use App\Models\{About, Blog, Faq, OrganizationTerm, Privacy, Term, Warranty, WarrantyCategory};
use App\Services\{LocalizationCatalog, WebsiteContentLocalization};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedWebsiteContentTranslations extends Command
{
    protected $signature = 'localization:seed-website-content';

    protected $description = 'Register public CMS content in the translation panel under stable record keys';

    public function handle(LocalizationCatalog $catalog): int
    {
        $registered = DB::transaction(function () use ($catalog) {
            $count = 0;
            $fields = [
                About::class => ['title', 'des'],
                Blog::class => ['title', 'short_des', 'des', 'seo_title', 'meta_description'],
                Faq::class => ['title', 'description'],
                Privacy::class => ['title', 'description'],
                Term::class => ['title', 'description'],
                OrganizationTerm::class => ['title', 'description'],
                Warranty::class => ['title', 'description'],
                WarrantyCategory::class => ['title', 'description'],
            ];
            foreach ($fields as $model => $columns) {
                foreach ($model::query()->lazyById() as $record) {
                    foreach ($columns as $field) {
                        $source = trim(html_entity_decode(strip_tags((string) $record->getAttribute($field)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        if ($source === '' || mb_strlen($source) > 20000) {
                            continue;
                        }
                        $key = WebsiteContentLocalization::key($record, $field);
                        $count += DB::table('localization_messages')->insertOrIgnore([
                            'scope' => 'website', 'message_key' => $key, 'key_hash' => hash('sha256', $key),
                            'source_fa' => $source, 'translations' => '[]',
                            'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                }
            }
            if ($count) {
                $catalog->touch();
            }
            return $count;
        });
        $this->info("Public CMS keys registered: {$registered}.");

        return self::SUCCESS;
    }
}
