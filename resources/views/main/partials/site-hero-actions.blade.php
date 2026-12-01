{{--
  Buttons of a site page header (part of site-hero.blade.php).
  @var array   $shActions  [["label" => key, "href" => url, "style" => "frame" (default) | "solid", "icon" => "fa-windows", "small" => bool, "download" => bool, "external" => bool, "disabled" => bool]]
  @var string  $shFrame    the employer's empty gold frame for the page direction (← in RTL, → in LTR)
--}}
@if ($shActions !== [])
  <ul class="sh__actions">
    @foreach ($shActions as $shAction)
      @php
        $shStyle = $shAction['style'] ?? 'frame';
        $shBtnClass = 'sh__btn sh__btn--' . $shStyle
          . (($shAction['small'] ?? false) ? ' sh__btn--sm' : '')
          . (empty($shAction['disabled']) ? '' : ' is-disabled');
      @endphp
      <li>
        <a href="{{ $shAction['href'] }}" class="{{ $shBtnClass }}"
           @if (!empty($shAction['download'])) download @endif
           @if (!empty($shAction['external'])) target="_blank" rel="noopener noreferrer" @endif
           @if (!empty($shAction['disabled'])) aria-disabled="true" tabindex="-1" @endif>
          @if ($shStyle === 'frame')
            <img src="{{ $shFrame }}" alt="" width="1086" height="367" aria-hidden="true">
          @elseif (!empty($shAction['icon']))
            <i class="fa {{ $shAction['icon'] }}" aria-hidden="true"></i>
          @endif
          <span>{{ site_text($shAction['label']) }}</span>
        </a>
      </li>
    @endforeach
  </ul>
@endif
