@php($languages = app(\App\Services\LocalizationCatalog::class)->languages())
@if (count($languages) > 1)
    <details class="standalone-language-picker" style="margin: 1rem; text-align: start">
        <summary>{{ site_text('انتخاب زبان') }}</summary>
        <ul style="display: flex; flex-wrap: wrap; gap: 1rem; padding-inline-start: 1rem">
            @foreach ($languages as $language)
                <li><a style="color: inherit" href="{{ request()->fullUrlWithQuery(['lang' => $language['code']]) }}" lang="{{ $language['code'] }}" hreflang="{{ $language['code'] }}" dir="{{ $language['direction'] }}" @if(app()->getLocale() === $language['code']) aria-current="true" @endif>{{ $language['native_name'] }}</a></li>
            @endforeach
        </ul>
    </details>
    <style>@media print { .standalone-language-picker { display: none !important; } }</style>
@endif
