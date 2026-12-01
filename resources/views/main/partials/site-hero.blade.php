{{--
  Loop site page header: the employer's raw artwork + an HTML text layer.

  Every word is a translation key in the admin panel (scope "website"); nothing is baked into
  the picture, and RTL/LTR follows <html dir>.

  The layout presets below describe each artwork: the physical side of its calm area (so the text
  never lands on the focal point, whatever the page direction is), the text tone, the aspect
  ratio of the desktop and the mobile picture, and where the picture is anchored when cropped.

  @var string  $shImage      asset stem under assets/site-hero (-desktop, -desktop-960, -mobile variants)
  @var string  $shId         layout id: home | windows | academy | about | faqs | contact | privacy | terms | blogs | careers
  @var string  $shClass      extra class for the page
  @var string  $shTitle      page title (translation key)
  @var bool    $shTitleGold  gold title (as in the employer's privacy header)
  @var string  $shEyebrow    small gold eyebrow above the title (translation key)
  @var bool    $shLogo       show the employer's LOOP logo next to the eyebrow
  @var array   $shLead       lead sentence(s) (translation keys)
  @var string  $shNote       smaller paragraph under the leads (translation key)
  @var string  $shRule       "title" | "lead": where the short gold rule is drawn
  @var array   $shActions    buttons, see site-hero-actions.blade.php
  @var array   $shItems      icon row, see site-hero-items.blade.php
  @var string  $shItemsLabel accessible name of the icon row (translation key)
  @var bool    $shDivider    gold "infinity" line above the foot
  @var string  $shFoot       small line at the bottom (translation key)
  @var string  $shFootNote   untranslated value printed right after the foot (a version number)
--}}
@php
  $shPresets = [
    //            tone     text side        desktop ratio   mobile ratio   picture anchor   extras
    'home'     => ['tone' => 'dark',  'side' => 'start', 'ar' => 1774 / 887, 'arm' => 853 / 1844, 'pos' => 'center',      'bottom' => true],
    'windows'  => ['tone' => 'dark',  'side' => 'left',  'ar' => 1774 / 887, 'arm' => 941 / 1672, 'pos' => 'center',      'narrow' => true],
    'academy'  => ['tone' => 'dark',  'side' => 'left',  'ar' => 1535 / 1024, 'arm' => 941 / 1672, 'pos' => 'center',      'card' => true],
    'about'    => ['tone' => 'dark',  'side' => 'right', 'ar' => 1536 / 864, 'arm' => 941 / 1672, 'pos' => 'center',      'narrow' => true, 'panel' => true],
    'faqs'     => ['tone' => 'dark',  'side' => 'left',  'ar' => 1672 / 941, 'arm' => 941 / 1672, 'pos' => 'center'],
    'contact'  => ['tone' => 'dark',  'side' => 'left',  'ar' => 1672 / 941, 'arm' => 941 / 1672, 'pos' => 'center'],
    'privacy'  => ['tone' => 'dark',  'side' => 'left',  'ar' => 1535 / 1024, 'arm' => 941 / 1672, 'pos' => 'center top', 'narrow' => true],
    'terms'    => ['tone' => 'light', 'side' => 'left',  'ar' => 1983 / 793, 'arm' => 941 / 1672, 'pos' => 'center',      'narrow' => true],
    'blogs'    => ['tone' => 'light', 'side' => 'left',  'ar' => 1536 / 1024, 'arm' => 941 / 1672, 'pos' => 'center'],
    'careers'  => ['tone' => 'dark',  'side' => 'left',  'ar' => 2095 / 751, 'arm' => 941 / 1672, 'pos' => 'center'],
  ];
  $shId = (string) ($shId ?? 'page');
  $shP = $shPresets[$shId] ?? $shPresets['about'];

  // Every optional argument needs a default: an undefined variable turns the whole page into a 500.
  $shTone = (string) ($shTone ?? $shP['tone']);
  $shSide = (string) ($shSide ?? $shP['side']);
  $shPanel = !empty($shP['panel']);
  $shBottom = !empty($shP['bottom']);
  $shImage = (string) ($shImage ?? $shId);
  $shTitle = (string) ($shTitle ?? '');
  $shTitleGold = (bool) ($shTitleGold ?? false);
  $shEyebrow = (string) ($shEyebrow ?? '');
  $shLogo = (bool) ($shLogo ?? false);
  $shLeads = array_values(array_filter(array_map('strval', $shLead ?? []), fn ($line) => trim($line) !== ''));
  $shNote = (string) ($shNote ?? '');
  $shRule = (string) ($shRule ?? '');
  $shActions = $shActions ?? [];
  $shItemsList = array_values(array_filter($shItems ?? [], fn ($item) => isset($item['label'])));
  $shItemsLabel = (string) ($shItemsLabel ?? '');
  $shDivider = (bool) ($shDivider ?? false);
  $shFoot = (string) ($shFoot ?? '');
  $shFootNote = trim((string) ($shFootNote ?? ''));

  $shClasses = trim('sh sh--' . $shTone . ' sh--' . $shSide
    . ($shBottom ? ' sh--bottom' : '') . (!empty($shP['narrow']) ? ' sh--narrow' : '')
    . (!empty($shP['card']) ? ' sh--card' : '') . ($shPanel ? ' sh--panel' : '')
    . ' ' . ($shClass ?? ''));
  $shAsset = static fn (string $name): string => asset('assets/site-hero/' . $name);
  // The employer's empty button frames carry the arrow on one end: ← for RTL pages, → for LTR.
  $shFrame = $shAsset('icons/frame-arrow-' . (request()->attributes->get('site_direction', 'rtl') === 'rtl' ? 'left' : 'right') . '.webp');
  $shHead = ['shAsset' => $shAsset];
@endphp
<section class="{{ $shClasses }}" id="{{ $shId }}-hero" aria-labelledby="{{ $shId }}-hero-title"
         style="--sh-ar: {{ $shP['ar'] }}; --sh-arm: {{ $shP['arm'] }}; --sh-pos: {{ $shP['pos'] }}">
  <picture aria-hidden="true">
    <source media="(max-width: 767px)" srcset="{{ $shAsset($shImage . '-mobile.webp') }}" width="941" height="{{ (int) round(941 / $shP['arm']) }}">
    <source media="(max-width: 1199px)" srcset="{{ $shAsset($shImage . '-desktop-960.webp') }}" width="960">
    <img src="{{ $shAsset($shImage . '-desktop.webp') }}" alt="" decoding="async" fetchpriority="high">
  </picture>

  <div class="container sh__inner">
    @if (!$shPanel)
      <div class="sh__box">
        @include('main.partials.site-hero-head', $shHead)
        @foreach ($shLeads as $shLine)
          <p class="sh__lead">{{ site_text($shLine) }}</p>
        @endforeach
        @if ($shNote !== '')
          <p class="sh__note">{{ site_text($shNote) }}</p>
        @endif
        @if ($shRule === 'lead' && ($shLeads !== [] || $shNote !== ''))
          <span class="sh__rule" aria-hidden="true"></span>
        @endif
        @unless ($shBottom)
          @include('main.partials.site-hero-items', ['shItemsList' => $shItemsList, 'shItemsLabel' => $shItemsLabel])
        @endunless
        {{-- The button comes last, as in the employer's Windows banner: title, copy, features, button. --}}
        @include('main.partials.site-hero-actions', ['shActions' => $shActions, 'shFrame' => $shFrame])
      </div>
    @else
      {{-- The artwork carries two thin gold lines across its panel: the leads sit between them and
           the rest below the second one (see .sh--panel). --}}
      <div class="sh__box sh__box--head">
        @include('main.partials.site-hero-head', $shHead)
      </div>
      <div class="sh__box sh__box--leads">
        @foreach ($shLeads as $shLine)
          <p class="sh__lead">{{ site_text($shLine) }}</p>
        @endforeach
      </div>
      <div class="sh__box sh__box--body">
        @if ($shNote !== '')
          <p class="sh__note">{{ site_text($shNote) }}</p>
        @endif
        @include('main.partials.site-hero-actions', ['shActions' => $shActions, 'shFrame' => $shFrame])
      </div>
    @endif

    @if ($shBottom)
      <div class="sh__bottom">
        @include('main.partials.site-hero-items', ['shItemsList' => $shItemsList, 'shItemsLabel' => $shItemsLabel])
        @if ($shDivider)
          <div class="sh__divider" aria-hidden="true"><img src="{{ $shAsset('icons/infinity.webp') }}" alt="" width="714" height="36"></div>
        @endif
        @if ($shFoot !== '')
          <p class="sh__foot">{{ site_text($shFoot) }}{{ $shFootNote !== '' ? ' ' . $shFootNote : '' }}</p>
        @endif
      </div>
    @elseif ($shFoot !== '')
      <p class="sh__foot">{{ site_text($shFoot) }}{{ $shFootNote !== '' ? ' ' . $shFootNote : '' }}</p>
    @endif
  </div>
</section>
