<?php

namespace Tests\Feature;

use App\Models\LocalizationLanguage;
use App\Services\LocalizationCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/*
 * Developer tool, not a regression test: writes every public page in every language to
 * LOOP_SITE_PREVIEW_DIR as static HTML, so the new headers can be opened in a browser and
 * screenshotted at real widths. Skipped unless that environment variable is set.
 *
 *   LOOP_SITE_PREVIEW_DIR=<dir> php artisan test --compact tests/Feature/SiteHeroPreviewTest.php
 */
class SiteHeroPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_write_site_pages_for_visual_review(): void
    {
        $outDir = getenv('LOOP_SITE_PREVIEW_DIR');
        if (!$outDir) {
            $this->markTestSkipped('Set LOOP_SITE_PREVIEW_DIR to write the preview pages.');
        }
        $languages = ['fa' => ['فارسی', 'rtl'], 'en' => ['English', 'ltr'], 'zh' => ['简体中文', 'ltr'], 'ms' => ['Bahasa Melayu', 'ltr'], 'fr' => ['Français', 'ltr'], 'ar' => ['العربية', 'rtl']];
        foreach ($languages as $code => [$native, $direction]) {
            LocalizationLanguage::updateOrCreate(['code' => $code], ['name' => $native, 'native_name' => $native, 'direction' => $direction, 'is_enabled' => true]);
        }
        LocalizationLanguage::whereNotIn('code', array_keys($languages))->update(['is_enabled' => false]);
        Artisan::call('localization:seed-site-heroes');
        app(LocalizationCatalog::class)->touch();
        if (!is_dir($outDir) && !mkdir($outDir, 0777, true)) {
            $this->fail('Could not create '.$outDir);
        }

        $pages = ['/' => 'home', '/about' => 'about', '/faqs' => 'faqs', '/contact' => 'contact', '/privacy' => 'privacy', '/terms' => 'terms', '/blogs' => 'blogs', '/careers' => 'careers'];
        foreach (array_keys($languages) as $code) {
            foreach ($pages as $path => $id) {
                $response = $this->get($path.'?lang='.$code);
                $response->assertOk();
                file_put_contents($outDir.DIRECTORY_SEPARATOR.($id === 'home' ? 'index' : $id).'-'.$code.'.html', $response->getContent());
            }
        }
        $this->assertTrue(is_file($outDir.DIRECTORY_SEPARATOR.'index-fa.html'));
    }
}
