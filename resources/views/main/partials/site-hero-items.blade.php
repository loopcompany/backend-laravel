{{--
  Icon row of a site page header (part of site-hero.blade.php).
  Each item is either one of the employer's icons ("icon" => png stem under assets/site-hero/icons)
  or a Font Awesome glyph ("fa" => class), followed by its translated label.
  @var array   $shItemsList
  @var string  $shItemsLabel accessible name of the row (translation key)
--}}
<ul class="sh__items"@if ($shItemsLabel !== '') aria-label="{{ site_text($shItemsLabel) }}"@endif>
  @foreach ($shItemsList as $shItem)
    <li class="sh__item">
      @if (isset($shItem['fa']))
        <i class="fa {{ $shItem['fa'] }} sh__fa" aria-hidden="true"></i>
      @elseif (isset($shItem['icon']))
        <img src="{{ asset('assets/site-hero/icons/' . $shItem['icon'] . '.webp') }}" alt="" width="192" height="192" loading="lazy">
      @endif
      <span>{{ site_text($shItem['label']) }}</span>
    </li>
  @endforeach
</ul>
