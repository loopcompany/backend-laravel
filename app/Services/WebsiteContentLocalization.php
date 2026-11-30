<?php

namespace App\Services;

use App\Models\LocalizationMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

class WebsiteContentLocalization
{
    public function __construct(private LocalizationCatalog $catalog) {}

    public static function key(Model $record, string $field): string
    {
        return 'content.website.'.$record->getTable().'.'.$record->getKey().'.'.$field;
    }

    public function text(Model $record, string $field): string
    {
        return $this->translation($record, $field) ?? (string) $record->getAttribute($field);
    }

    public function richText(Model $record, string $field): HtmlString
    {
        $translation = $this->translation($record, $field);

        // Translation editors enter plain text. Existing CMS markup keeps its original renderer.
        return new HtmlString($translation === null ? (string) $record->getAttribute($field) : nl2br(e($translation)));
    }

    private function translation(Model $record, string $field): ?string
    {
        $locale = app()->getLocale();
        $revision = $this->catalog->revision();
        if ($locale === 'fa' || $revision === 0) {
            return null;
        }

        $hash = hash('sha256', self::key($record, $field));
        $value = Cache::remember("localization.content.{$revision}.{$locale}.{$hash}", 3600, function () use ($locale, $hash) {
            $row = LocalizationMessage::query()->where('scope', 'website')->where('key_hash', $hash)->first();
            return $row?->translations[$locale] ?? '';
        });

        return $value !== '' ? $value : null;
    }
}
