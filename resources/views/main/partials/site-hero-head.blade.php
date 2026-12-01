{{--
  Brand row and title of a site page header (part of site-hero.blade.php).
  @var string  $shId
  @var string  $shTitle      page title (translation key)
  @var bool    $shTitleGold  gold title (as in the employer's privacy header)
  @var string  $shEyebrow    small gold eyebrow above the title (translation key)
  @var bool    $shLogo       show the employer's LOOP logo next to the eyebrow
  @var string  $shRule       "title" | "lead": where the short gold rule is drawn
  @var string  $shAsset      helper: asset url under assets/site-hero
--}}
@if ($shLogo || $shEyebrow !== '')
  <div class="sh__brand">
    @if ($shLogo)
      <img src="{{ $shAsset('icons/logo.webp') }}" alt="LOOP" width="320" height="114">
    @endif
    @if ($shEyebrow !== '')
      <span class="sh__eyebrow">{{ site_text($shEyebrow) }}</span>
    @endif
  </div>
@endif
<h1 class="sh__title{{ $shTitleGold ? ' sh__title--gold' : '' }}" id="{{ $shId }}-hero-title">{{ site_text($shTitle) }}</h1>
@if ($shRule === 'title')
  <span class="sh__rule" aria-hidden="true"></span>
@endif
