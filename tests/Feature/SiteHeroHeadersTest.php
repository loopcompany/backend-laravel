<?php

namespace Tests\Feature;

use App\Models\LocalizationLanguage;
use App\Models\LocalizationMessage;
use App\Services\LocalizationCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/*
 * Employer request of 2026-11-30: every site page header is the raw artwork, and its words and
 * buttons are real text registered in the admin translation panel with translations for every
 * enabled language.
 */
class SiteHeroHeadersTest extends TestCase
{
    use RefreshDatabase;

    private const LANGUAGES = [
        'en' => ['انگلیسی', 'English', 'ltr'],
        'zh' => ['چینی', '简体中文', 'ltr'],
        'ms' => ['مالایی', 'Bahasa Melayu', 'ltr'],
        'fr' => ['فرانسوی', 'Français', 'ltr'],
        'ar' => ['عربی', 'العربية', 'rtl'],
    ];

    /** route path => (layout id, image stem) */
    private const PAGES = [
        '/' => 'home',
        '/about' => 'about',
        '/faqs' => 'faqs',
        '/contact' => 'contact',
        '/privacy' => 'privacy',
        '/terms' => 'terms',
        '/blogs' => 'blogs',
        '/careers' => 'careers',
    ];

    private function enableLanguages(): void
    {
        // Some languages are already seeded (fa/en): update them and create the rest, all enabled.
        foreach (self::LANGUAGES as $code => [$name, $native, $direction]) {
            LocalizationLanguage::updateOrCreate(['code' => $code], ['name' => $name, 'native_name' => $native, 'direction' => $direction, 'is_enabled' => true]);
        }
        LocalizationLanguage::whereNotIn('code', array_merge(['fa'], array_keys(self::LANGUAGES)))->update(['is_enabled' => false]);
    }

    private function texts(): array
    {
        return require resource_path('localization/site-heroes.php');
    }

    public function test_every_header_text_is_registered_with_a_translation_for_every_language(): void
    {
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();

        $missing = [];
        foreach ($this->texts() as $row) {
            $message = LocalizationMessage::where('scope', 'website')->where('message_key', $row['key'])->first();
            if (!$message) {
                $missing[] = $row['key'].' (not registered)';
                continue;
            }
            $translations = $message->translations ?? [];
            foreach (array_keys(self::LANGUAGES) as $code) {
                if (($translations[$code] ?? '') === '') {
                    $missing[] = $row['key'].' → '.$code;
                }
            }
        }
        $this->assertSame([], $missing, 'Header texts missing from the admin translation panel');

        $sample = LocalizationMessage::where('scope', 'website')->where('message_key', 'شروع مسیر')->first();
        $this->assertSame('Start the journey', $sample->translations['en']);
        $this->assertSame('ابدأ الرحلة', $sample->translations['ar']);
        $this->assertGreaterThan(60, $this->texts());
    }

    public function test_the_seed_command_never_overwrites_a_translation_the_admin_edited(): void
    {
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();
        $key = hash('sha256', 'شروع مسیر');
        $row = DB::table('localization_messages')->where('key_hash', $key)->first();
        $translations = json_decode($row->translations, true);
        $translations['en'] = 'Edited by the employer';
        DB::table('localization_messages')->where('key_hash', $key)->update(['translations' => json_encode($translations, JSON_UNESCAPED_UNICODE)]);

        $this->artisan('localization:seed-site-heroes')->assertSuccessful();

        $row = DB::table('localization_messages')->where('key_hash', $key)->first();
        $translations = json_decode($row->translations, true);
        $this->assertSame('Edited by the employer', $translations['en'], 'An admin edit must survive re-running the seed');
        $this->assertSame('ابدأ الرحلة', $translations['ar'], 'Untouched cells keep their translation');
    }

    public function test_the_seed_command_fills_a_cell_that_was_left_empty(): void
    {
        $this->enableLanguages();
        // A key that is already registered with an empty translation (what `localization:seed` produces).
        DB::table('localization_messages')->insert([
            'scope' => 'website', 'message_key' => 'شروع مسیر', 'key_hash' => hash('sha256', 'شروع مسیر'),
            'source_fa' => 'شروع مسیر', 'translations' => json_encode(['en' => ''], JSON_UNESCAPED_UNICODE),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->artisan('localization:seed-site-heroes')->assertSuccessful();

        $translations = json_decode(DB::table('localization_messages')->where('key_hash', hash('sha256', 'شروع مسیر'))->value('translations'), true);
        $this->assertSame('Start the journey', $translations['en']);
        $this->assertSame('Commencer le parcours', $translations['fr']);
    }

    public function test_only_languages_enabled_in_the_panel_receive_translations(): void
    {
        $this->enableLanguages();
        LocalizationLanguage::where('code', 'ms')->update(['is_enabled' => false]);

        $this->artisan('localization:seed-site-heroes')->assertSuccessful();

        $translations = json_decode(DB::table('localization_messages')->where('key_hash', hash('sha256', 'شروع مسیر'))->value('translations'), true);
        $this->assertSame('Start the journey', $translations['en']);
        $this->assertArrayNotHasKey('ms', $translations);
    }

    public function test_every_page_renders_the_raw_artwork_header_in_every_language(): void
    {
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();
        app(LocalizationCatalog::class)->touch();

        $directions = ['fa' => 'rtl'];
        foreach (self::LANGUAGES as $code => [, , $direction]) {
            $directions[$code] = $direction;
        }
        foreach ($directions as $locale => $direction) {
            foreach (self::PAGES as $path => $id) {
                $response = $this->get($path.'?lang='.$locale);
                $response->assertOk();
                $html = $response->getContent();
                $label = "$path [$locale]";

                $this->assertSame(0, substr_count($html, 'loop-translated-hero'), "$label: the old text-only hero must be gone");
                // The section of THIS page is present with the raw picture (mobile + desktop sources).
                $this->assertMatchesRegularExpression('/<section class="sh sh--(dark|light) sh--[a-z]+[^"]*" id="'.preg_quote($id, '/').'-hero"/u', $html, "$label: shared header section");
                $this->assertStringContainsString('/assets/site-hero/'.$id.'-mobile.webp', $html, "$label: mobile artwork");
                $this->assertStringContainsString('/assets/site-hero/'.$id.'-desktop.webp', $html, "$label: desktop artwork");
                $this->assertStringContainsString('/assets/css/loop-site-hero.css', $html, "$label: header stylesheet");
                $this->assertSame(1, preg_match('/<html lang="'.preg_quote($locale, '/').'" dir="'.$direction.'"/', $html), "$label: document direction follows the language");
                // The h1 carries a translated title (never the Persian source in another language).
                preg_match('/<h1 class="sh__title[^"]*"[^>]*>(.*?)<\/h1>/us', $html, $title);
                $this->assertNotEmpty($title[1] ?? '', "$label: header title rendered");
                if ($locale !== 'fa' && $locale !== 'ar') {
                    // In Latin/Chinese languages no header title is left in Arabic script.
                    // (Arabic shares the Arabic script with Persian, so it is checked by exact text below.)
                    $this->assertSame(0, preg_match('/[\x{0600}-\x{06FF}]/u', $title[1]), "$label: title «{$title[1]}» must be translated");
                    // Every button label is translated too (gold frame or gold pill).
                    preg_match_all('/<a href="[^"]*" class="sh__btn[^"]*"[^>]*>(?:(?!<\/a>).)*<span>(.*?)<\/span>/us', $html, $buttons);
                    foreach ($buttons[1] as $button) {
                        $this->assertSame(0, preg_match('/^[\x{0600}-\x{06FF}\x{200C}\s]+$/u', trim(html_entity_decode($button))), "$label: button «{$button}» must be translated");
                    }
                }
            }
        }
    }

    public function test_the_home_header_shows_the_employer_devices_and_translated_buttons(): void
    {
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();
        app(LocalizationCatalog::class)->touch();

        $fa = $this->get('/?lang=fa')->assertOk()->getContent();
        foreach (['device-services', 'device-hard-disk', 'device-printer', 'device-case', 'device-monitor', 'device-laptop'] as $icon) {
            $this->assertStringContainsString('/assets/site-hero/icons/'.$icon.'.webp', $fa);
        }
        $this->assertStringContainsString('/assets/site-hero/icons/logo.webp', $fa);
        $this->assertStringContainsString('/assets/site-hero/icons/frame-arrow-left.webp', $fa);
        $this->assertStringContainsString('شروع مسیر', $fa);

        $en = $this->get('/?lang=en')->assertOk()->getContent();
        $this->assertStringContainsString('Start the journey', $en);
        $this->assertStringContainsString('Log in to your LOOP account', $en);
        $this->assertStringContainsString('Every connection, a new beginning', $en);
        $this->assertStringContainsString('Hard disk', $en);
    }

    public function test_inner_pages_show_their_own_words_and_the_old_baked_images_are_not_referenced(): void
    {
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();
        app(LocalizationCatalog::class)->touch();

        $checks = [
            '/faqs?lang=en' => ['Frequently asked questions', 'Quick search'],
            '/privacy?lang=fr' => ['Confidentialité', 'Chiffrement'],
            '/terms?lang=ar' => ['الأحكام واللوائح', 'الشفافية'],
            '/blogs?lang=zh' => ['文章与教程', '专业文章'],
            '/careers?lang=ms' => ['Kerjasama dengan Loop', 'Kami membina masa depan bersama'],
            '/contact?lang=en' => ['Every path leads to a connection', 'Direct message'],
            '/about?lang=fr' => ['L’innovation pour demain', 'Nous avons créé un écosystème créatif'],
        ];
        foreach ($checks as $url => $needles) {
            // Blade escapes typographic quotes ("’" → "&#039;"); compare against the decoded text.
            $html = html_entity_decode($this->get($url)->assertOk()->getContent(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            foreach ($needles as $needle) {
                $this->assertStringContainsString($needle, $html, "{$url} must show «{$needle}»");
            }
        }

        // The old baked images are no longer referenced by any page header (Blade comments excluded:
        // they name the file they replaced on purpose).
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('new-style/hero-home.webp', $home);
        $this->assertStringNotContainsString('new-style/windows-banner.jpg', $home);
        $index = preg_replace('/\{\{--.*?--\}\}/us', '', file_get_contents(resource_path('views/main/index.blade.php')));
        $this->assertStringNotContainsString('academysec1.jpeg', $index);
    }

    public function test_every_header_string_in_the_pages_has_a_translation_entry(): void
    {
        // Collect every string a page passes to the shared header (title, eyebrow, leads, facts,
        // button labels, icon labels, foot) by evaluating the include arguments for real. A typo
        // in a page, or a key glued to a variable, would silently leave that line in Persian in
        // every other language, so the pages and the translation file must agree exactly.
        $used = [];
        $collect = function (array $arguments) use (&$used): void {
            foreach (['shTitle', 'shEyebrow', 'shNote', 'shFoot', 'shItemsLabel'] as $single) {
                if (($arguments[$single] ?? '') !== '') {
                    $used[$arguments[$single]] = true;
                }
            }
            foreach (['shLead', 'shFacts'] as $list) {
                foreach ($arguments[$list] ?? [] as $line) {
                    $used[$line] = true;
                }
            }
            foreach (['shActions', 'shItems'] as $rows) {
                foreach ($arguments[$rows] ?? [] as $row) {
                    $used[$row['label']] = true;
                }
            }
        };

        // The Windows banner reads the download settings into its arguments; the app provides
        // route() and config(), these three stand in for the rest.
        $siteDownloadsPaused = false;
        $winDetected = ['is_windows' => true];
        $suggestedBuild = ['url' => 'https://example.test/loop.exe', 'version' => '9.9.9'];

        $files = array_merge(
            [resource_path('views/main/index.blade.php'), resource_path('views/main/partials/windows-app.blade.php')],
            array_map(fn ($page) => resource_path("views/main/{$page}.blade.php"), ['about', 'faqs', 'contact', 'privacy', 'terms', 'blogs', 'careers'])
        );
        $includes = 0;
        foreach ($files as $file) {
            $source = file_get_contents($file);
            $source = preg_replace_callback(
                "/@include\('main\.partials\.site-hero',\s*(\[.*?\n\s*\])\)/us",
                function (array $match) use (&$includes, $collect, $siteDownloadsPaused, $winDetected, $suggestedBuild): string {
                    $includes++;
                    $collect(eval('return '.$match[1].';'));

                    return '';
                },
                $source
            );
            $this->assertDoesNotMatchRegularExpression("/@include\('main\.partials\.site-hero'/", $source, basename($file).' has an include the test could not read');
        }

        $this->assertSame(10, $includes, 'ten headers use the shared component');
        $this->assertGreaterThan(60, count($used), 'the header strings were collected from the pages');
        $keys = [];
        foreach ($this->texts() as $row) {
            $keys[$row['key']] = true;
        }
        $missing = array_values(array_diff(array_keys($used), array_keys($keys)));
        $this->assertSame([], $missing, 'Header strings used in the pages but missing from resources/localization/site-heroes.php');

        $unused = array_values(array_diff(array_keys($keys), array_keys($used)));
        $this->assertSame([], $unused, 'Translation entries that no header uses any more');
    }

    public function test_the_windows_version_number_is_printed_after_the_translated_label(): void
    {
        config()->set('downloads.site_paused', true);
        $this->enableLanguages();
        $this->artisan('localization:seed-site-heroes')->assertSuccessful();
        app(LocalizationCatalog::class)->touch();

        // The version is data, not a translation key: the label must still come out in French.
        $html = html_entity_decode($this->get('/?lang=fr')->assertOk()->getContent(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $this->assertMatchesRegularExpression('/Version du logiciel :\s*<\/?[a-z]*>?\s*1\.\d+\.\d+/u', $html);
        $this->assertStringNotContainsString('نسخه نرم‌افزار: 1.', $html);
    }

    public function test_all_header_assets_exist_on_disk(): void
    {
        $public = public_path('assets/site-hero');
        foreach (['home', 'windows', 'academy', 'about', 'faqs', 'contact', 'privacy', 'terms', 'blogs', 'careers'] as $stem) {
            $this->assertFileExists($public.'/'.$stem.'-desktop.webp', $stem.' desktop artwork');
            $this->assertFileExists($public.'/'.$stem.'-mobile.webp', $stem.' mobile artwork');
        }
        foreach (['device-laptop', 'device-monitor', 'device-case', 'device-printer', 'device-hard-disk', 'device-services', 'infinity', 'logo', 'frame-arrow-left', 'frame-arrow-right', 'value-shield', 'value-user-shield', 'value-scales', 'value-lock', 'value-fingerprint'] as $icon) {
            $this->assertFileExists($public.'/icons/'.$icon.'.webp', $icon.' icon');
        }
        $this->assertFileExists(public_path('assets/css/loop-site-hero.css'));
    }
}
