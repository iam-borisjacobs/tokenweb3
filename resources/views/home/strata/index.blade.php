@extends('home.strata.layout')

@section('is_home', '1')
@section('title', $settings->site_title ?? 'Trust and Security in Web3 Crypto Investment')

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $currency = $settings->currency ?? '$';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
    $planActionUrl = auth()->check() ? route('mplans') : route('register');
    $primaryHeroUrl = auth()->check() ? route('dashboard') : route('register');

    $rawPlans = (isset($mplans) && $mplans->count() > 0)
        ? $mplans
        : ((isset($plans) && $plans->count() > 0) ? $plans : collect([]));

    $planVisibility = \App\Models\Plans::resolveFrontendVisibility($settings);
    $displayPlans = \App\Models\Plans::filterForFrontend($rawPlans, $settings);

    $tierPresets = [
        'bronze' => [
            'tag' => 'Retail Pro',
            'stops' => ['#f2b279', '#b5672c', '#5d2e0f'],
            'stroke' => '#ffd6b0',
            'letter' => '#ffdfc0',
            'innerBg' => '#17121c',
            'innerStroke' => '#9ff0ec',
        ],
        'silver' => [
            'tag' => 'Growth Alpha',
            'stops' => ['#f2f5ff', '#9ca6bf', '#485066'],
            'stroke' => '#ffffff',
            'letter' => '#eef3ff',
            'innerBg' => '#141522',
            'innerStroke' => '#9ff0ec',
        ],
        'gold' => [
            'tag' => 'Institutional',
            'stops' => ['#9ff0ec', '#7c62eb', '#4d19b1'],
            'stroke' => '#9ff0ec',
            'letter' => '#d9fffe',
            'innerBg' => '#100d1d',
            'innerStroke' => '#9ff0ec',
        ],
        'diamond' => [
            'tag' => 'VIP Sovereign',
            'stops' => ['#c6fbff', '#3c8cf0', '#2c1d7e'],
            'stroke' => '#c7f9ff',
            'letter' => '#eafcff',
            'innerBg' => '#0d1324',
            'innerStroke' => '#9ff0ec',
        ],
    ];
    $tierOrder = ['bronze', 'silver', 'gold', 'diamond'];
    $brandInitial = strtoupper(substr(trim($siteName), 0, 1) ?: 'V');

    $normalizedPlans = [];
    foreach ($displayPlans as $idx => $p) {
        $isTruckPlan = method_exists($p, 'isTruck')
            ? $p->isTruck()
            : (strtolower(trim((string) ($p->category ?? ''))) === 'truck');
        $categoryKey = $isTruckPlan ? 'truck' : 'crypto';
        $categoryLabel = method_exists($p, 'getCategoryLabelAttribute')
            ? $p->category_label
            : ($isTruckPlan ? 'Trucking & Assets' : 'Crypto & Trading');

        $nameLower = strtolower($p->name ?? '');
        if ($isTruckPlan) {
            $tierKey = 'truck';
            $preset = $tierPresets[$tierOrder[$idx % 4]];
        } elseif (str_contains($nameLower, 'diamond') || str_contains($nameLower, 'vip') || str_contains($nameLower, 'sovereign')) {
            $tierKey = 'diamond';
            $preset = $tierPresets['diamond'];
        } elseif (str_contains($nameLower, 'gold') || str_contains($nameLower, 'institutional') || str_contains($nameLower, 'pro')) {
            $tierKey = 'gold';
            $preset = $tierPresets['gold'];
        } elseif (str_contains($nameLower, 'silver') || str_contains($nameLower, 'growth')) {
            $tierKey = 'silver';
            $preset = $tierPresets['silver'];
        } elseif (str_contains($nameLower, 'bronze') || str_contains($nameLower, 'starter') || str_contains($nameLower, 'basic')) {
            $tierKey = 'bronze';
            $preset = $tierPresets['bronze'];
        } else {
            $tierKey = $tierOrder[$idx % 4];
            $preset = $tierPresets[$tierKey];
        }

        $rateDisplay = \App\Models\Plans::formatRateDisplay($p, $currency);
        $intervalDisplay = !empty($p->increment_interval) ? $p->increment_interval : 'Daily';
        $minDisplay = $currency . number_format((float) $p->min_price);
        $maxDisplay = $currency . number_format((float) $p->max_price);
        $durationDisplay = !empty($p->expiration) ? $p->expiration : '7 Days';
        $tagLabel = $isTruckPlan ? 'Trucking & Assets' : $preset['tag'];
        $cleanName = trim(preg_replace('/\bplan\b/i', '', (string) $p->name)) ?: $p->name;
        $shortTabName = strlen($cleanName) > 15 ? explode(' ', $cleanName)[0] : $cleanName;
        $planKey = 'plan-' . $p->id;
        $isFeatured = (!$isTruckPlan && $tierKey === 'gold')
            || ($displayPlans->count() >= 3 && $idx === 2 && !$displayPlans->contains(function($x){ return str_contains(strtolower($x->name ?? ''), 'gold'); }));

        $imageUrl = $p->image_url ?? asset('themes/ecx/assets/images/plans/' . ($isTruckPlan ? 'truck_logistics_fleet.jpg' : 'plan_gold_ecx.jpg'));
        $fallbackImageUrl = $p->fallback_image_url ?? asset('themes/ecx/assets/images/plans/' . ($isTruckPlan ? 'truck_logistics_fleet.jpg' : 'plan_gold_ecx.jpg'));

        $highlights = $isTruckPlan
            ? [
                $minDisplay . ' – ' . $maxDisplay . ' fleet allocation range',
                'Automated ' . $rateDisplay . ' ' . strtolower($intervalDisplay) . ' freight payouts',
                'Duration: ' . $durationDisplay . ' · 100% protected principal',
                !empty($p->expected_return) ? ('Expected Return: ' . $p->expected_return) : 'Asset-backed commercial fleet & 24/7 desk',
            ]
            : [
                $minDisplay . ' – ' . $maxDisplay . ' capital range',
                'Automated ' . $rateDisplay . ' ' . strtolower($intervalDisplay) . ' drops',
                'Duration: ' . $durationDisplay . ' · 100% protected principal',
                !empty($p->expected_return) ? ('Expected Return: ' . $p->expected_return) : 'Instant withdrawals & 24/7 desk',
            ];

        $rightCopy = $isTruckPlan
            ? ('Capital allocated into ' . $p->name . ' funds revenue-generating commercial fleet and logistics operations managed by ' . $siteName . ', delivering ' . $rateDisplay . ' ' . strtolower($intervalDisplay) . ' automated distributions over ' . $durationDisplay . ' with 100% protected principal.')
            : ('Capital allocated into ' . $p->name . ' routes across ' . $siteName . ' market-neutral liquidity pools with ' . $rateDisplay . ' ' . strtolower($intervalDisplay) . ' automated distributions over ' . $durationDisplay . ' and protected principal.');

        $normalizedPlans[] = [
            'id' => $p->id,
            'key' => $planKey,
            'tier' => $tierKey,
            'category' => $categoryKey,
            'categoryLabel' => $categoryLabel,
            'isTruck' => $isTruckPlan,
            'imageUrl' => $imageUrl,
            'fallbackImageUrl' => $fallbackImageUrl,
            'preset' => $preset,
            'name' => $p->name,
            'shortTab' => $shortTabName,
            'tag' => $tagLabel,
            'rate' => $rateDisplay,
            'interval' => $intervalDisplay,
            'min' => $minDisplay,
            'max' => $maxDisplay,
            'duration' => $durationDisplay,
            'expectedReturn' => $p->expected_return ?? null,
            'gift' => (float) ($p->gift ?? 0),
            'isFeatured' => $isFeatured,
            'kicker' => $idx === 0 ? ($strata['plans_spotlight_kicker'] ?? 'Most Popular') : $tagLabel,
            'leftTitle' => $idx === 0 ? ($strata['plans_spotlight_title'] ?? 'Get Started Immediately') : ('Scale With ' . $shortTabName),
            'leftDesc' => 'Entry from ' . $minDisplay . ' with automated ' . strtolower($intervalDisplay) . ' returns.',
            'entry' => $minDisplay,
            'yieldBadge' => $rateDisplay . ' / ' . $intervalDisplay . ' · ' . $durationDisplay,
            'ctaText' => auth()->check() ? ('Invest in ' . $shortTabName) : 'Get Started',
            'ctaUrl' => $planActionUrl,
            'rightTitle' => $p->name,
            'rightTag' => $tagLabel,
            'rightCopy' => $rightCopy,
            'included' => $highlights,
        ];
    }

    if (empty($normalizedPlans) && $rawPlans->isEmpty()) {
        $fallbackSpecs = [
            ['bronze', 'Bronze Plan', 'Bronze', 'Retail Pro', '+20%', 'Daily', '$1,000', '$4,999', '7 Days', '140%', false, 'plan_bronze_ecx.jpg'],
            ['silver', 'Silver Plan', 'Silver', 'Growth Alpha', '+40%', 'Daily', '$5,000', '$24,999', '14 Days', '560%', false, 'plan_silver_ecx.jpg'],
            ['gold', 'Gold Plan', 'Gold', 'Institutional', '+60%', 'Daily', '$25,000', '$74,999', '21 Days', '1260%', true, 'plan_gold_ecx.jpg'],
            ['diamond', 'Diamond Plan', 'Diamond', 'VIP Sovereign', '+80%', 'Daily', '$75,000', '$150,000', '30 Days', '2400%', false, 'plan_diamond_ecx.jpg'],
        ];
        foreach ($fallbackSpecs as $idx => $f) {
            $fbImg = asset('themes/ecx/assets/images/plans/' . $f[11]);
            $normalizedPlans[] = [
                'id' => $idx + 1,
                'key' => 'plan-' . $f[0],
                'tier' => $f[0],
                'category' => 'crypto',
                'categoryLabel' => 'Crypto & Trading',
                'isTruck' => false,
                'imageUrl' => $fbImg,
                'fallbackImageUrl' => asset('themes/ecx/assets/images/plans/plan_gold_ecx.jpg'),
                'preset' => $tierPresets[$f[0]],
                'name' => $f[1],
                'shortTab' => $f[2],
                'tag' => $f[3],
                'rate' => $f[4],
                'interval' => $f[5],
                'min' => $f[6],
                'max' => $f[7],
                'duration' => $f[8],
                'expectedReturn' => $f[9],
                'gift' => 0,
                'isFeatured' => $f[10],
                'kicker' => $idx === 0 ? ($strata['plans_spotlight_kicker'] ?? 'Most Popular') : $f[3],
                'leftTitle' => $idx === 0 ? ($strata['plans_spotlight_title'] ?? 'Get Started Immediately') : ('Scale With ' . $f[2]),
                'leftDesc' => 'Accessible ' . $f[6] . ' entry with automated daily payouts.',
                'entry' => $f[6],
                'yieldBadge' => $f[4] . ' / ' . $f[5] . ' · ' . $f[8],
                'ctaText' => auth()->check() ? ('Invest in ' . $f[2]) : 'Get Started',
                'ctaUrl' => $planActionUrl,
                'rightTitle' => $f[1],
                'rightTag' => $f[3],
                'rightCopy' => 'Capital routes across ' . $siteName . ' market-neutral liquidity pools with automated ' . $f[4] . ' daily drops and 100% protected principal.',
                'included' => [
                    $f[6] . ' – ' . $f[7] . ' capital range',
                    'Automated ' . $f[4] . ' daily drops',
                    'Duration: ' . $f[8] . ' · 100% protected principal',
                    'Instant withdrawals & 24/7 desk',
                ],
            ];
        }
    }

    $cryptoPlansCount = count(array_filter($normalizedPlans, fn($x) => !$x['isTruck']));
    $truckPlansCount = count(array_filter($normalizedPlans, fn($x) => $x['isTruck']));
    $hasBothCategories = ($cryptoPlansCount > 0 && $truckPlansCount > 0);
    $hasOnlyTruckPlans = ($truckPlansCount > 0 && $cryptoPlansCount === 0);

    $defaultPlansIntro = \App\Models\Settings::getStrataDefaults($siteName)['plans_intro'];
    $plansIntroText = $strata['plans_intro'] ?? $defaultPlansIntro;
    if ($plansIntroText === $defaultPlansIntro) {
        if ($hasOnlyTruckPlans) {
            $plansIntroText = 'Asset-backed commercial trucking and logistics investment packages built for automated recurring payouts, segregated principal protection, and transparent performance.';
        } elseif ($hasBothCategories) {
            $plansIntroText = 'Structured Web3 crypto vaults and commercial fleet asset packages built for automated recurring returns, segregated principal protection, and transparent liquidity.';
        }
    }

    $spotlightJson = [];
    foreach ($normalizedPlans as $np) {
        $spotlightJson[$np['key']] = [
            'kicker' => $np['kicker'],
            'leftTitle' => $np['leftTitle'],
            'leftDesc' => $np['leftDesc'],
            'entry' => $np['entry'],
            'yieldBadge' => $np['yieldBadge'],
            'ctaText' => $np['ctaText'],
            'ctaUrl' => $np['ctaUrl'],
            'rightTitle' => $np['rightTitle'],
            'rightTag' => $np['rightTag'],
            'rightCopy' => $np['rightCopy'],
            'included' => $np['included'],
            'imageUrl' => $np['imageUrl'],
            'fallbackImageUrl' => $np['fallbackImageUrl'],
            'isTruck' => $np['isTruck'],
            'category' => $np['category'],
            'categoryLabel' => $np['categoryLabel'],
        ];
    }
    $firstPlan = $normalizedPlans[0] ?? null;
@endphp

    <div class="viewport-shell" id="top">
      <main class="hero-canvas">
        <!-- 1. Header -->
        <header class="hero-header">
          @include('home.strata.partials.header-inner', ['isHomeHeader' => true])
        </header>

        <!-- 1.5. Top Market Ticker Bar -->
        @if(($strata['show_ticker'] ?? 'yes') === 'yes')
        <section class="market-ticker" data-anim="ticker" aria-label="Live market quotes">
          <div class="ticker-track">
            <div class="ticker-pill"><span class="ticker-symbol">USD/JPY</span><span class="ticker-price">154.12</span><span class="ticker-delta is-down">↘ -0.18%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">BNB/USD</span><span class="ticker-price">$578.30</span><span class="ticker-delta is-up">↗ +0.95%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">NASDAQ</span><span class="ticker-price">18,245.80</span><span class="ticker-delta is-up">↗ +0.72%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">S&amp;P 500</span><span class="ticker-price">5,862.10</span><span class="ticker-delta is-up">↗ +0.48%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">BTC/USD</span><span class="ticker-price">$91,428.50</span><span class="ticker-delta is-up">↗ +2.14%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">ETH/USD</span><span class="ticker-price">$3,452.10</span><span class="ticker-delta is-up">↗ +1.85%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">EUR/USD</span><span class="ticker-price">1.0894</span><span class="ticker-delta is-up">↗ +0.12%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">SOL/USD</span><span class="ticker-price">$154.20</span><span class="ticker-delta is-up">↗ +3.42%</span></div>
            <div class="ticker-pill"><span class="ticker-symbol">USDT/USD</span><span class="ticker-price">$1.0001</span><span class="ticker-delta is-up">↗ +0.01%</span></div>
            <!-- Seamless Loop Duplicate Set -->
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">USD/JPY</span><span class="ticker-price">154.12</span><span class="ticker-delta is-down">↘ -0.18%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">BNB/USD</span><span class="ticker-price">$578.30</span><span class="ticker-delta is-up">↗ +0.95%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">NASDAQ</span><span class="ticker-price">18,245.80</span><span class="ticker-delta is-up">↗ +0.72%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">S&amp;P 500</span><span class="ticker-price">5,862.10</span><span class="ticker-delta is-up">↗ +0.48%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">BTC/USD</span><span class="ticker-price">$91,428.50</span><span class="ticker-delta is-up">↗ +2.14%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">ETH/USD</span><span class="ticker-price">$3,452.10</span><span class="ticker-delta is-up">↗ +1.85%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">EUR/USD</span><span class="ticker-price">1.0894</span><span class="ticker-delta is-up">↗ +0.12%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">SOL/USD</span><span class="ticker-price">$154.20</span><span class="ticker-delta is-up">↗ +3.42%</span></div>
            <div class="ticker-pill" aria-hidden="true"><span class="ticker-symbol">USDT/USD</span><span class="ticker-price">$1.0001</span><span class="ticker-delta is-up">↗ +0.01%</span></div>
          </div>
        </section>
        @endif

        <!-- 2. Left Column -->
        <section class="hero-left" aria-labelledby="hero-heading">
          <h1 id="hero-heading" class="hero-headline">
            <span class="headline-mask"><span class="headline-line" data-anim="headline">{{ $strata['hero_line_1'] }}</span></span>
            <span class="headline-mask"><span class="headline-line" data-anim="headline">{{ $strata['hero_line_2'] }}</span></span>
            <span class="headline-mask"><span class="headline-line" data-anim="headline">{{ $strata['hero_line_3'] }}</span></span>
          </h1>

          <p class="hero-subline" data-anim="subline">{{ $strata['hero_subline'] }}</p>

          <div class="hero-cta-row">
            <a href="{{ $primaryHeroUrl }}" class="btn-pill btn-primary" data-anim="cta-primary">
              {{ auth()->check() ? 'Go to Dashboard' : $strata['hero_primary_cta'] }}
            </a>
            <a href="#investment-plans" class="btn-pill btn-secondary glass" data-anim="cta-secondary">
              {{ $strata['hero_secondary_cta'] }}
            </a>
          </div>

          <div class="hero-stats" aria-label="Platform scale metrics">
            <div class="stat-item" data-anim="stat">
              <span class="stat-value">{{ $strata['stat_1_value'] }}</span>
              <span class="stat-label">{{ $strata['stat_1_label'] }}</span>
            </div>
            <span class="stat-divider" data-anim="stat-divider" aria-hidden="true"></span>
            <div class="stat-item" data-anim="stat">
              <span class="stat-value">{{ $strata['stat_2_value'] }}</span>
              <span class="stat-label">{{ $strata['stat_2_label'] }}</span>
            </div>
            <span class="stat-divider" data-anim="stat-divider" aria-hidden="true"></span>
            <div class="stat-item" data-anim="stat">
              <span class="stat-value">{{ $strata['stat_3_value'] }}</span>
              <span class="stat-label">{{ $strata['stat_3_label'] }}</span>
            </div>
          </div>
        </section>

        <!-- 3 & 4. Right Half Self-Hosted Artwork + 3D Glass Coins -->
        <section class="hero-visual" aria-label="{{ $siteName }} layered architecture showcase">
          <div class="artwork-stage" data-anim="artwork">
            <div class="artwork-mask">
              <img
                class="artwork-still"
                src="{{ asset('themes/strata/assets/media/hero-slabs.webp') }}"
                alt="Floating translucent isometric glass data slabs glowing from teal to violet"
                width="1200"
                height="1200"
                decoding="async"
              />
              <video
                id="heroVideo"
                class="artwork-video"
                src="{{ asset('themes/strata/assets/media/hero-slabs.mp4') }}"
                poster="{{ asset('themes/strata/assets/media/hero-slabs.webp') }}"
                muted
                loop
                playsinline
                preload="auto"
                aria-hidden="true"
              ></video>
            </div>
          </div>

          <!-- Top-Left 3D Translucent Glowing USDT Coin -->
          <div class="coin-3d-wrap coin-usdt" data-anim="coin" role="img" aria-label="Glowing translucent 3D USDT glass coin">
            <div class="coin-aura" aria-hidden="true"></div>
            <div class="coin-rig">
              <div class="coin-hover-layer">
                <div class="coin-face-back" aria-hidden="true"></div>
                <div class="coin-rim-slice s-1" aria-hidden="true"></div>
                <div class="coin-rim-slice s-2" aria-hidden="true"></div>
                <div class="coin-rim-slice s-3" aria-hidden="true"></div>
                <div class="coin-rim-slice s-4" aria-hidden="true"></div>
                <div class="coin-rim-slice s-5" aria-hidden="true"></div>
                <div class="coin-rim-slice s-6" aria-hidden="true"></div>
                <div class="coin-rim-slice s-7" aria-hidden="true"></div>
                <div class="coin-rim-slice s-8" aria-hidden="true"></div>
                <div class="coin-rim-slice s-9" aria-hidden="true"></div>

                <div class="coin-core-optics" aria-hidden="true">
                  <svg viewBox="0 0 200 200" fill="none">
                    <defs>
                      <pattern id="usdtDots" width="14" height="14" patternUnits="userSpaceOnUse">
                        <circle cx="7" cy="7" r="1.2" fill="var(--coin-dot-color)"></circle>
                      </pattern>
                      <radialGradient id="usdtDotFade" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#fff" stop-opacity="0.55"></stop>
                        <stop offset="68%" stop-color="#fff" stop-opacity="0.2"></stop>
                        <stop offset="100%" stop-color="#fff" stop-opacity="0"></stop>
                      </radialGradient>
                      <mask id="usdtDotMask">
                        <rect width="200" height="200" fill="url(#usdtDotFade)"></rect>
                      </mask>
                    </defs>
                    <circle cx="100" cy="100" r="92" fill="url(#usdtDots)" mask="url(#usdtDotMask)"></circle>
                    <polygon points="100,26 164,63 164,137 100,174 36,137 36,63" stroke="var(--coin-teal-strong)" stroke-opacity="0.35" stroke-width="1.4"></polygon>
                  </svg>
                </div>

                <div class="coin-face-front" aria-hidden="true"></div>

                <div class="coin-emblem-shadow" aria-hidden="true">
                  <svg class="coin-emblem-svg" viewBox="0 0 120 120" fill="none">
                    <path d="M24 27H96V42.5H68V54.5C82.8 55.6 93.8 59.1 93.8 63.3C93.8 67.5 82.8 71.1 68 72.1V97H52V72.1C37.2 71.1 26.2 67.5 26.2 63.3C26.2 59.1 37.2 55.6 52 54.5V42.5H24V27Z" fill="var(--coin-violet-strong)"></path>
                  </svg>
                </div>

                <div class="coin-emblem-front" aria-hidden="true">
                  <svg class="coin-emblem-svg" viewBox="0 0 120 120" fill="none">
                    <defs>
                      <linearGradient id="usdtEmblemGrad" x1="18" y1="16" x2="104" y2="104" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="var(--coin-emblem-fill-a)"></stop>
                        <stop offset="48%" stop-color="var(--coin-emblem-fill-b)"></stop>
                        <stop offset="100%" stop-color="var(--coin-emblem-fill-c)"></stop>
                      </linearGradient>
                    </defs>
                    <path d="M25 27H95V42H67.5V96H52.5V42H25V27Z" fill="url(#usdtEmblemGrad)" fill-opacity="0.88" stroke="var(--coin-emblem-stroke)" stroke-width="1.8" stroke-linejoin="round"></path>
                    <path d="M67.5 53.6C82.4 54.6 93.5 58.1 93.5 62.4C93.5 67.3 78.5 71.2 60 71.2C41.5 71.2 26.5 67.3 26.5 62.4C26.5 58.1 37.6 54.6 52.5 53.6V59.2C43.1 60 36.8 61.4 36.8 62.8C36.8 64.9 47.2 66.7 60 66.7C72.8 66.7 83.2 64.9 83.2 62.8C83.2 61.4 76.9 60 67.5 59.2V53.6Z" fill="url(#usdtEmblemGrad)" fill-opacity="0.96" stroke="var(--coin-emblem-stroke)" stroke-width="1.5" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom-Right 3D Translucent Glowing Bitcoin Coin -->
          <div class="coin-3d-wrap coin-btc" data-anim="coin" role="img" aria-label="Glowing translucent 3D Bitcoin glass coin">
            <div class="coin-aura" aria-hidden="true"></div>
            <div class="coin-rig">
              <div class="coin-hover-layer">
                <div class="coin-face-back" aria-hidden="true"></div>
                <div class="coin-rim-slice s-1" aria-hidden="true"></div>
                <div class="coin-rim-slice s-2" aria-hidden="true"></div>
                <div class="coin-rim-slice s-3" aria-hidden="true"></div>
                <div class="coin-rim-slice s-4" aria-hidden="true"></div>
                <div class="coin-rim-slice s-5" aria-hidden="true"></div>
                <div class="coin-rim-slice s-6" aria-hidden="true"></div>
                <div class="coin-rim-slice s-7" aria-hidden="true"></div>
                <div class="coin-rim-slice s-8" aria-hidden="true"></div>
                <div class="coin-rim-slice s-9" aria-hidden="true"></div>

                <div class="coin-core-optics" aria-hidden="true">
                  <svg viewBox="0 0 200 200" fill="none">
                    <defs>
                      <pattern id="btcDots" width="14" height="14" patternUnits="userSpaceOnUse">
                        <circle cx="7" cy="7" r="1.2" fill="var(--coin-dot-color)"></circle>
                      </pattern>
                      <radialGradient id="btcDotFade" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#fff" stop-opacity="0.55"></stop>
                        <stop offset="68%" stop-color="#fff" stop-opacity="0.2"></stop>
                        <stop offset="100%" stop-color="#fff" stop-opacity="0"></stop>
                      </radialGradient>
                      <mask id="btcDotMask">
                        <rect width="200" height="200" fill="url(#btcDotFade)"></rect>
                      </mask>
                    </defs>
                    <circle cx="100" cy="100" r="92" fill="url(#btcDots)" mask="url(#btcDotMask)"></circle>
                    <circle cx="100" cy="100" r="71" stroke="var(--coin-violet-strong)" stroke-opacity="0.4" stroke-width="1.4" stroke-dasharray="4 6"></circle>
                  </svg>
                </div>

                <div class="coin-face-front" aria-hidden="true"></div>

                <div class="coin-emblem-shadow" aria-hidden="true">
                  <svg class="coin-emblem-svg" viewBox="0 0 120 120" fill="none">
                    <g transform="rotate(12 60 60)">
                      <path d="M47 16H55.5V27H63.5V16H72V27.6C82.4 29.4 89.2 35.4 89.2 44.3C89.2 51.1 85.1 56.1 78.6 58.3C86.7 60.4 91.6 66.2 91.6 74.1C91.6 84.5 83.4 91.2 72 92.5V104H63.5V93H55.5V104H47V93H34V82.5H41.5V37.5H34V27H47V16Z" fill="var(--coin-teal-strong)"></path>
                    </g>
                  </svg>
                </div>

                <div class="coin-emblem-front" aria-hidden="true">
                  <svg class="coin-emblem-svg" viewBox="0 0 120 120" fill="none">
                    <defs>
                      <linearGradient id="btcEmblemGrad" x1="20" y1="14" x2="100" y2="106" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="var(--coin-emblem-fill-a)"></stop>
                        <stop offset="46%" stop-color="var(--coin-emblem-fill-b)"></stop>
                        <stop offset="100%" stop-color="var(--coin-emblem-fill-c)"></stop>
                      </linearGradient>
                    </defs>
                    <g transform="rotate(12 60 60)">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M47.5 16H56V27H63.5V16H72V27.6C82.4 29.4 89 35.4 89 44.2C89 51 84.9 56 78.3 58.1C86.5 60.2 91.4 66 91.4 73.9C91.4 84.2 83.3 91 72 92.3V104H63.5V92.8H56V104H47.5V92.8H34.5V82.5H42V37.5H34.5V27.2H47.5V16ZM55 37.5V54.2H66.2C72.2 54.2 76 51.3 76 45.8C76 40.4 72.2 37.5 66.2 37.5H55ZM55 63.6V82.5H68.1C74.7 82.5 78.6 79.2 78.6 73C78.6 66.9 74.7 63.6 68.1 63.6H55Z" fill="url(#btcEmblemGrad)" fill-opacity="0.92" stroke="var(--coin-emblem-stroke)" stroke-width="1.75" stroke-linejoin="round"></path>
                    </g>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- 5. Full-Bleed Crossed Diagonal Scrolling Investment Partners Ribbon -->
    @if(($strata['show_partners'] ?? 'yes') === 'yes')
    <section class="partners-ribbon-band" data-anim="logo" aria-label="Major investment partners">
      <div class="partners-ribbon-back" aria-hidden="true"></div>
      <ul class="hero-logos">
        @for($loopPass = 0; $loopPass < 2; $loopPass++)
        <li class="partner-group" @if($loopPass === 1) aria-hidden="true" @else role="presentation" @endif>
          <span class="partner-card partner-robinhood">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19.5 3.5C13.6 4.2 8.9 7.8 6.8 13.3L4.5 19.5L8.2 17.6C13.5 15.8 18.2 10.9 19.5 3.5Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"></path><path d="M5.4 18.6L14.2 9.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>
            <span class="partner-name">Robinhood</span>
          </span>
          <span class="partner-card partner-tesla">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3.5 6.4C7.8 4.9 16.2 4.9 20.5 6.4L19.1 8.6C16.2 7.8 14.3 7.8 12.8 8.9L12 20.5L11.2 8.9C9.7 7.8 7.8 7.8 4.9 8.6L3.5 6.4Z" fill="currentColor"></path></svg>
            <span class="partner-name">TESLA</span>
          </span>
          <span class="partner-card partner-blackrock">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 18.5L12 4.5L20 18.5H4Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"></path><path d="M8.5 18.5L12 12L15.5 18.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"></path></svg>
            <span class="partner-name">BlackRock</span>
          </span>
          <span class="partner-card partner-goldman">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="1.8"></rect><path d="M8.5 12H15.5M12 8.5V15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>
            <span class="partner-name">Goldman Sachs</span>
          </span>
          <span class="partner-card partner-coinbase">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.9"></circle><path d="M14.8 9.2C14.1 8.4 13.1 8 12 8C9.8 8 8 9.8 8 12C8 14.2 9.8 16 12 16C13.1 16 14.1 15.6 14.8 14.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
            <span class="partner-name">coinbase</span>
          </span>
          <span class="partner-card partner-morgan">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 17V11M10 17V7M15 17V10M20 17V5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"></path></svg>
            <span class="partner-name">Morgan Stanley</span>
          </span>
          <span class="partner-card partner-fidelity">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5L20.5 12L12 20.5L3.5 12L12 3.5Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"></path><circle cx="12" cy="12" r="2.6" fill="currentColor"></circle></svg>
            <span class="partner-name">Fidelity</span>
          </span>
          <span class="partner-card partner-jpmorgan">
            <svg class="partner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5L19 6.5V12.2C19 16.4 15.9 19.3 12 20.8C8.1 19.3 5 16.4 5 12.2V6.5L12 3.5Z" stroke="currentColor" stroke-width="1.85" stroke-linejoin="round"></path></svg>
            <span class="partner-name">J.P. Morgan</span>
          </span>
        </li>
        @endfor
      </ul>
    </section>
    @endif

    <!-- Below-the-Fold Landing Sections -->
    <div class="landing-sections">
      <!-- Section 1: Core Trust Pillars -->
      <section class="lp-section lp-section-tight-top" id="pillars" aria-labelledby="pillars-heading">
        <div class="lp-container">
          <div class="pillars-head lp-reveal">
            <h2 id="pillars-heading" class="lp-heading">
              {{ $strata['pillars_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['pillars_heading_accent'] }}</span>
              <span class="lp-heading-muted">{{ $strata['pillars_heading_suffix'] }}</span>
            </h2>
            <p class="lp-copy">{{ $strata['pillars_intro'] }}</p>
          </div>

          <div class="pillars-deck lp-reveal" role="group" aria-label="{{ $siteName }} core trust pillars">
            <article class="pillar-card" data-pillar-card="0" tabindex="0" aria-pressed="false">
              <span class="pillar-num">01.</span>
              <h3 class="pillar-title">{{ $strata['pillar_1_title'] }}</h3>
              <p class="pillar-desc">{{ $strata['pillar_1_desc'] }}</p>
              <button type="button" class="pillar-cta" data-modal="pillar-01">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>

            <article class="pillar-card is-featured" data-pillar-card="1" tabindex="0" aria-pressed="true">
              <span class="pillar-num">02.</span>
              <h3 class="pillar-title">{{ $strata['pillar_2_title'] }}</h3>
              <p class="pillar-desc">{{ $strata['pillar_2_desc'] }}</p>
              <button type="button" class="pillar-cta" data-modal="pillar-02">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>

            <article class="pillar-card" data-pillar-card="2" tabindex="0" aria-pressed="false">
              <span class="pillar-num">03.</span>
              <h3 class="pillar-title">{{ $strata['pillar_3_title'] }}</h3>
              <p class="pillar-desc">{{ $strata['pillar_3_desc'] }}</p>
              <button type="button" class="pillar-cta" data-modal="pillar-03">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>
          </div>
        </div>
      </section>

      <!-- Section 2: Trusted Platform Anytime & Anywhere -->
      <section class="lp-section" id="platform" aria-labelledby="platform-heading">
        <div class="lp-container">
          <div class="platform-split">
            <div class="wave-stage lp-reveal" aria-label="Interactive multi-asset market curve">
              <svg class="wave-svg" viewBox="0 0 540 468" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                  <linearGradient id="strataWaveStroke" x1="0" y1="234" x2="540" y2="160" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#9ff0ec" stop-opacity="0.16"></stop>
                    <stop offset="28%" stop-color="#9ff0ec" stop-opacity="0.95"></stop>
                    <stop offset="68%" stop-color="#7c63eb" stop-opacity="0.95"></stop>
                    <stop offset="100%" stop-color="#6f5adc" stop-opacity="0.06"></stop>
                  </linearGradient>
                  <linearGradient id="strataWaveGlow" x1="0" y1="234" x2="540" y2="160" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#9ff0ec" stop-opacity="0"></stop>
                    <stop offset="45%" stop-color="#9ff0ec" stop-opacity="0.45"></stop>
                    <stop offset="100%" stop-color="#6f5adc" stop-opacity="0"></stop>
                  </linearGradient>
                </defs>
                <path d="M -18 228 C 34 190, 74 256, 108 234 C 148 206, 174 148, 212 162 C 266 182, 294 230, 344 210 C 402 186, 444 128, 522 106" stroke="url(#strataWaveGlow)" stroke-width="10" stroke-linecap="round"></path>
                <path d="M -18 228 C 34 190, 74 256, 108 234 C 148 206, 174 148, 212 162 C 266 182, 294 230, 344 210 C 402 186, 444 128, 522 106" stroke="url(#strataWaveStroke)" stroke-width="2" stroke-linecap="round"></path>
              </svg>

              <div class="wave-card wave-card-top">
                <div class="wave-stat-row">
                  <span class="wave-stat-rule" aria-hidden="true"></span>
                  <span class="wave-stat-value" id="waveTopMetric">$4,528 USD</span>
                </div>
                <p class="wave-stat-caption" id="waveTopCaption">
                  Real-time {{ $siteName }} settlement benchmark verified across global liquidity venues.
                </p>
              </div>

              <button type="button" class="wave-node wave-node-btc is-active" data-wave-token="btc" aria-label="Inspect Bitcoin metrics" aria-pressed="true" title="Bitcoin (BTC)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.8 11.4c1.2-.5 1.9-1.5 1.9-2.8 0-1.9-1.4-3-3.5-3.3V3h-1.8v2.2H9.9V3H8.1v2.2H5.6v1.9h1.4c.5 0 .8.3.8.8v8.2c0 .5-.3.8-.8.8H5.6V19h2.5v2.2h1.8V19h1.5v2.2h1.8V19c2.5-.3 4.2-1.5 4.2-3.7 0-1.7-.9-3.1-2.6-3.9zM10.1 7.1h2.4c1.2 0 1.9.6 1.9 1.6s-.7 1.6-1.9 1.6h-2.4V7.1zm2.8 9.9h-2.8v-3.5h2.8c1.4 0 2.2.7 2.2 1.8 0 1.1-.8 1.7-2.2 1.7z"></path></svg>
              </button>

              <button type="button" class="wave-node wave-node-eth" data-wave-token="eth" aria-label="Inspect Ethereum metrics" aria-pressed="false" title="Ethereum (ETH)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2L5.8 12.2 12 15.8l6.2-3.6L12 2zm0 15.2l-6.2-3.5L12 22l6.2-8.3-6.2 3.5z"></path></svg>
              </button>

              <button type="button" class="wave-node wave-node-usdt" data-wave-token="usdt" aria-label="Inspect Tether USDT metrics" aria-pressed="false" title="Tether (USDT)">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 4.5h14v3h-5.4v2.7c3 .2 5.2 1 5.2 2s-2.2 1.8-5.2 2v5.3h-3.2v-5.3c-3-.2-5.2-1-5.2-2s2.2-1.8 5.2-2V7.5H5v-3zm5.4 7c-2 .2-3.3.6-3.3 1s1.3.8 3.3 1c1 .1 2.2.1 3.2 0 2-.2 3.3-.6 3.3-1s-1.3-.8-3.3-1v1.1h-3.2V11.5z"></path></svg>
              </button>

              <div class="wave-card wave-card-rate">
                <div class="rate-label" id="waveRateLabel">Average Rate · BTC</div>
                <div class="rate-figure" id="waveRateFigure">$4,528 USD</div>
                <div class="rate-meta">
                  <span class="rate-delta" id="waveRateDelta">↗ +45.66%</span>
                  <span id="waveRateDate">Live</span>
                </div>
                <svg class="mini-area-svg" viewBox="0 0 220 62" fill="none" aria-hidden="true">
                  <defs>
                    <linearGradient id="miniAreaFill" x1="110" y1="0" x2="110" y2="62" gradientUnits="userSpaceOnUse">
                      <stop offset="0%" stop-color="#9ff0ec" stop-opacity="0.34"></stop>
                      <stop offset="100%" stop-color="#6f5adc" stop-opacity="0"></stop>
                    </linearGradient>
                  </defs>
                  <path id="waveMiniArea" d="M 0 54 C 36 22, 62 34, 96 42 C 128 48, 152 14, 178 18 C 196 22, 208 38, 220 44 L 220 62 L 0 62 Z" fill="url(#miniAreaFill)"></path>
                  <path id="waveMiniLine" d="M 0 54 C 36 22, 62 34, 96 42 C 128 48, 152 14, 178 18 C 196 22, 208 38, 220 44" stroke="#9ff0ec" stroke-width="1.9" stroke-linecap="round"></path>
                  <circle id="waveMiniDot" cx="176" cy="18" r="3.5" fill="#9ff0ec"></circle>
                </svg>
              </div>

              <div class="wave-card wave-card-bottom-right">
                <div class="wave-stat-row">
                  <span class="wave-stat-rule" aria-hidden="true"></span>
                  <span class="wave-stat-value" id="waveBottomMetric">144,528 BTC</span>
                </div>
                <p class="wave-stat-caption" id="waveBottomCaption">
                  Custodied reserve volume attested on-chain across {{ $siteName }} vault nodes.
                </p>
              </div>
            </div>

            <div class="lp-reveal">
              <h2 id="platform-heading" class="lp-heading">
                <span class="lp-heading-muted">{{ $strata['platform_heading_muted_1'] }}</span>
                <span class="lp-heading-accent">{{ $strata['platform_heading_accent'] }}</span><br />
                {{ $strata['platform_heading_rest'] }}
              </h2>

              <div class="platform-stars" aria-label="Rated 5 out of 5 by institutional partners">
                @for($s = 0; $s < 5; $s++)
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"></path></svg>
                @endfor
              </div>

              <div class="platform-paragraphs">
                <p class="lp-copy">{{ $strata['platform_para_1'] }}</p>
                <p class="lp-copy">{{ $strata['platform_para_2'] }}</p>
              </div>

              <div class="platform-actions">
                <a href="{{ route('services') }}" class="lp-btn-violet">
                  <span>{{ $strata['platform_primary_cta'] }}</span>
                  <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <button type="button" class="lp-link-ghost" data-modal="ask-question">{{ $strata['platform_secondary_cta'] }}</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 3: Build Your Crypto Portfolio -->
      <section class="lp-section" id="portfolio" aria-labelledby="portfolio-heading">
        <div class="lp-container">
          <div class="portfolio-head lp-reveal">
            <h2 id="portfolio-heading" class="lp-heading">
              <span class="lp-heading-muted">{{ $strata['portfolio_heading_prefix'] }}</span>
              <span class="lp-heading-accent">{{ $strata['portfolio_heading_accent'] }}</span>
              <span class="lp-heading-muted">{{ $strata['portfolio_heading_suffix'] }}</span>
            </h2>
            <p class="lp-copy">{{ $strata['portfolio_intro'] }}</p>
          </div>

          <div class="portfolio-grid lp-reveal" role="group" aria-label="Three steps to build your portfolio">
            <article class="step-card" data-step-card="0" tabindex="0" aria-pressed="false">
              <div class="step-medallion" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
              </div>
              <h3 class="step-title">{{ $strata['step_1_title'] }}</h3>
              <p class="step-desc">{{ $strata['step_1_desc'] }}</p>
              <button type="button" class="step-cta" data-modal="step-fund">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>

            <article class="step-card is-featured" data-step-card="1" tabindex="0" aria-pressed="true">
              <div class="step-medallion" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
              </div>
              <h3 class="step-title">{{ $strata['step_2_title'] }}</h3>
              <p class="step-desc">{{ $strata['step_2_desc'] }}</p>
              <button type="button" class="step-cta" data-modal="step-verify">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>

            <article class="step-card" data-step-card="2" tabindex="0" aria-pressed="false">
              <div class="step-medallion" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path></svg>
              </div>
              <h3 class="step-title">{{ $strata['step_3_title'] }}</h3>
              <p class="step-desc">{{ $strata['step_3_desc'] }}</p>
              <button type="button" class="step-cta" data-modal="step-trade">
                <span>Learn More</span>
                <svg class="lp-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </button>
            </article>
          </div>
        </div>
      </section>

      <!-- Section 4: What's New + Dual Smartphone Showcase -->
      <section class="lp-section" id="mobile-features" aria-labelledby="new-heading">
        <div class="lp-container">
          <div class="new-split">
            <div class="lp-reveal">
              <h2 id="new-heading" class="lp-heading">
                {{ $strata['mobile_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['mobile_heading_accent'] }}</span>
                <span class="lp-heading-muted">{{ $strata['mobile_heading_suffix'] }}</span>
              </h2>

              <div class="new-intro-row">
                <span class="new-intro-rule" aria-hidden="true"></span>
                <p class="lp-copy">{{ $strata['mobile_intro'] }}</p>
              </div>

              <div class="new-features-grid">
                <button type="button" class="new-feature-btn" data-modal="feature-security">
                  <span class="new-feature-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                  </span>
                  <span>
                    <span class="new-feature-title">{{ $strata['feature_1_title'] }}</span>
                    <span class="new-feature-desc">{{ $strata['feature_1_desc'] }}</span>
                  </span>
                </button>

                <button type="button" class="new-feature-btn" data-modal="feature-recurring">
                  <span class="new-feature-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                  </span>
                  <span>
                    <span class="new-feature-title">{{ $strata['feature_2_title'] }}</span>
                    <span class="new-feature-desc">{{ $strata['feature_2_desc'] }}</span>
                  </span>
                </button>
              </div>
            </div>

            <div class="phones-stage lp-reveal" aria-label="{{ $siteName }} mobile app preview">
              <div class="phones-scene">
                <div class="phones-glow" aria-hidden="true"></div>
                <svg class="phones-trend-svg" viewBox="0 0 572 514" fill="none" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                  <defs>
                    <linearGradient id="phoneRibbonGrad" x1="205" y1="158" x2="570" y2="386" gradientUnits="userSpaceOnUse">
                      <stop offset="0%" stop-color="#9ff0ec" stop-opacity="0.92"></stop>
                      <stop offset="48%" stop-color="#7c63eb" stop-opacity="0.92"></stop>
                      <stop offset="82%" stop-color="#9ff0ec" stop-opacity="0.88"></stop>
                      <stop offset="100%" stop-color="#9ff0ec" stop-opacity="0.18"></stop>
                    </linearGradient>
                    <filter id="phoneDotGlow" x="-80%" y="-80%" width="260%" height="260%">
                      <feGaussianBlur stdDeviation="4" result="blur"></feGaussianBlur>
                      <feMerge><feMergeNode in="blur"></feMergeNode><feMergeNode in="SourceGraphic"></feMergeNode></feMerge>
                    </filter>
                  </defs>
                  <path d="M 312 198 C 272 162, 226 144, 212 166 S 256 320, 356 362 S 518 418, 570 342" stroke="url(#phoneRibbonGrad)" stroke-width="1.85" stroke-linecap="round"></path>
                  <circle cx="212" cy="166" r="4.2" fill="#9ff0ec" filter="url(#phoneDotGlow)"></circle>
                  <circle cx="523" cy="386" r="4.2" fill="#a58eff" filter="url(#phoneDotGlow)"></circle>
                </svg>

                <div class="phone-back" aria-hidden="true">
                  <span class="phone-side-btn phone-btn-mute"></span>
                  <span class="phone-side-btn phone-btn-vol-up"></span>
                  <span class="phone-side-btn phone-btn-vol-down"></span>
                  <div class="phone-camera-island">
                    <span class="phone-lens phone-lens-1"></span>
                    <span class="phone-lens phone-lens-2"></span>
                    <span class="phone-lens phone-lens-3"></span>
                    <span class="phone-flash"></span>
                    <span class="phone-lidar"></span>
                    <span class="phone-mic"></span>
                  </div>
                </div>

                <div class="phone-front">
                  <span class="phone-power-btn" aria-hidden="true"></span>
                  <div class="phone-screen">
                    <div class="phone-top-bar" aria-hidden="true">
                      <span class="phone-lang">Eng ⌄</span>
                      <span class="phone-speaker"></span>
                    </div>

                    <div class="phone-chart-wrap" aria-hidden="true">
                      <svg class="phone-chart-svg" viewBox="0 0 226 176" fill="none">
                        <defs>
                          <linearGradient id="inPhoneLine" x1="0" y1="76" x2="226" y2="128" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#9ff0ec"></stop>
                            <stop offset="58%" stop-color="#9ff0ec"></stop>
                            <stop offset="100%" stop-color="#9c83ff"></stop>
                          </linearGradient>
                          <filter id="inPhoneGlow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur stdDeviation="3" result="b"></feGaussianBlur>
                            <feMerge><feMergeNode in="b"></feMergeNode><feMergeNode in="SourceGraphic"></feMergeNode></feMerge>
                          </filter>
                        </defs>
                        <path d="M -4 84 L 30 48 L 44 102 L 106 14 L 116 98 L 154 54 L 160 158 L 222 86" stroke="url(#inPhoneLine)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" filter="url(#inPhoneGlow)"></path>
                      </svg>

                      <span class="phone-coin phone-coin-btc">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M14.8 11.4c1.2-.5 1.9-1.5 1.9-2.8 0-1.9-1.4-3-3.5-3.3V3h-1.8v2.2H9.9V3H8.1v2.2H5.6v1.9h1.4c.5 0 .8.3.8.8v8.2c0 .5-.3.8-.8.8H5.6V19h2.5v2.2h1.8V19h1.5v2.2h1.8V19c2.5-.3 4.2-1.5 4.2-3.7 0-1.7-.9-3.1-2.6-3.9zM10.1 7.1h2.4c1.2 0 1.9.6 1.9 1.6s-.7 1.6-1.9 1.6h-2.4V7.1zm2.8 9.9h-2.8v-3.5h2.8c1.4 0 2.2.7 2.2 1.8 0 1.1-.8 1.7-2.2 1.7z"></path></svg>
                      </span>
                      <span class="phone-coin phone-coin-eth">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L6 12.2 12 15.8l6-3.6L12 2zm0 15.2l-6-3.5L12 22l6-8.3-6 3.5z"></path></svg>
                      </span>
                      <span class="phone-coin phone-coin-usdt">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M5 4.5h14v3h-5.4v2.7c3 .2 5.2 1 5.2 2s-2.2 1.8-5.2 2v5.3h-3.2v-5.3c-3-.2-5.2-1-5.2-2s2.2-1.8 5.2-2V7.5H5v-3zm5.4 7c-2 .2-3.3.6-3.3 1s1.3.8 3.3 1c1 .1 2.2.1 3.2 0 2-.2 3.3-.6 3.3-1s-1.3-.8-3.3-1v1.1h-3.2V11.5z"></path></svg>
                      </span>
                    </div>

                    <div class="phone-copy">
                      <h3 class="phone-title">{{ $strata['phone_title'] }}</h3>
                      <p class="phone-sub">{{ $strata['phone_subtitle'] }}</p>
                      <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="phone-signin-btn">
                        {{ auth()->check() ? 'Dashboard' : 'Sign In' }}
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 5: Dynamic Investment Plans (Synced Live with Admin → Investment Plans) -->
      @if(!empty($normalizedPlans) && $firstPlan)
      <section class="lp-section" id="investment-plans" aria-labelledby="plans-heading">
        <div class="lp-container">
          <div class="plans-header-row lp-reveal">
            <div class="plans-header">
              <h2 id="plans-heading" class="lp-heading">
                {{ $strata['plans_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['plans_heading_accent'] }}</span>
              </h2>
              <p class="lp-copy">{{ $plansIntroText }}</p>
            </div>

            @if($hasBothCategories)
              <div class="plans-filter-bar" role="tablist" aria-label="Filter investment plans by category">
                <button type="button" class="plans-filter-btn is-active" data-plan-filter="all" role="tab" aria-selected="true">
                  <span>All Plans</span>
                  <span class="plans-filter-count">{{ count($normalizedPlans) }}</span>
                </button>
                <button type="button" class="plans-filter-btn" data-plan-filter="crypto" role="tab" aria-selected="false">
                  <svg class="plans-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5h4a1.5 1.5 0 0 1 0 3h-4v-3zm0 3h4.5a1.5 1.5 0 0 1 0 3H9.5v-3z"></path></svg>
                  <span>Crypto &amp; Trading</span>
                  <span class="plans-filter-count">{{ $cryptoPlansCount }}</span>
                </button>
                <button type="button" class="plans-filter-btn" data-plan-filter="truck" role="tab" aria-selected="false">
                  <svg class="plans-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13" rx="1"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                  <span>Trucking &amp; Assets</span>
                  <span class="plans-filter-count">{{ $truckPlansCount }}</span>
                </button>
              </div>
            @endif
          </div>

          <div class="plans-grid lp-reveal" data-plans-grid data-visible-count="{{ count($normalizedPlans) }}">
            @foreach($normalizedPlans as $index => $np)
              <article
                class="plan-card plan-card--{{ $np['tier'] }} {{ $np['isTruck'] ? 'plan-card--truck' : 'plan-card--crypto' }} {{ $index === 0 ? 'is-selected-plan' : '' }} {{ $np['isFeatured'] ? 'is-featured-plan' : '' }}"
                data-plan-card="{{ $np['key'] }}"
                data-plan-category="{{ $np['category'] }}"
                tabindex="0"
              >
                <div class="plan-banner plan-banner--photo">
                  <img
                    class="plan-banner-img"
                    src="{{ $np['imageUrl'] }}"
                    alt="{{ $np['name'] }}"
                    loading="lazy"
                    onerror="this.onerror=null; this.src='{{ $np['fallbackImageUrl'] }}';"
                  />
                  <div class="plan-banner-overlay" aria-hidden="true"></div>
                  <span class="plan-tier-badge plan-tier-badge--{{ $np['tier'] }}">
                    @if($np['isTruck'])
                      <svg class="plan-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="15" height="12" rx="1"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.2"></circle><circle cx="18.5" cy="18.5" r="2.2"></circle></svg>
                    @endif
                    <span>{{ $np['tag'] }}</span>
                  </span>
                  <span class="plan-duration-badge">
                    <svg class="plan-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15.5 14"></polyline></svg>
                    <span>{{ $np['duration'] }}</span>
                  </span>
                </div>

                <div class="plan-body">
                  <h3 class="plan-name">{{ $np['name'] }}</h3>
                  <div class="plan-return">
                    <span class="plan-return-rate">{{ $np['rate'] }}</span>
                    <span class="plan-return-period">/ {{ $np['interval'] }}</span>
                  </div>
                  <div class="plan-capital-box">
                    <div class="plan-capital-row">
                      <span class="plan-capital-label">Min Capital:</span>
                      <span class="plan-capital-val">{{ $np['min'] }}</span>
                    </div>
                    <div class="plan-capital-row">
                      <span class="plan-capital-label">Max Capital:</span>
                      <span class="plan-capital-val">{{ $np['max'] }}</span>
                    </div>
                  </div>
                  <ul class="plan-spec-list">
                    <li class="plan-spec-item">
                      <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                      <span><strong>Duration:</strong> {{ $np['duration'] }}</span>
                    </li>
                    <li class="plan-spec-item">
                      <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                      <span><strong>Principal:</strong> 100% Protected</span>
                    </li>
                    <li class="plan-spec-item">
                      <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                      <span><strong>{{ $np['interval'] }} {{ $np['isTruck'] ? 'Payouts' : 'Drops' }}:</strong> Fully Automated</span>
                    </li>
                    <li class="plan-spec-item">
                      <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                      @if(!empty($np['expectedReturn']))
                        <span><strong>Expected Return:</strong> {{ $np['expectedReturn'] }}</span>
                      @elseif($np['isTruck'])
                        <span><strong>Asset Class:</strong> Verified Commercial Fleet</span>
                      @else
                        <span><strong>Support:</strong> 24/7 Dedicated Desk</span>
                      @endif
                    </li>
                  </ul>
                  <div class="plan-cta-btn">
                    <a href="{{ $np['ctaUrl'] }}">Start With {{ $np['min'] }}</a>
                  </div>
                </div>
              </article>
            @endforeach
          </div>

          <!-- Interactive Comparison Spotlight -->
          <div class="plan-spotlight lp-reveal" aria-live="polite">
            <div class="plan-spotlight-left">
              <div>
                <span class="spotlight-kicker">
                  <span class="spotlight-kicker-dot" aria-hidden="true"></span>
                  <span id="spotlightKicker">{{ $firstPlan['kicker'] }}</span>
                </span>
                <h3 class="spotlight-left-title" id="spotlightLeftTitle">{{ $firstPlan['leftTitle'] }}</h3>
                <p class="spotlight-left-desc" id="spotlightLeftDesc">{{ $firstPlan['leftDesc'] }}</p>

                <div class="spotlight-tabs" role="tablist" aria-label="Compare investment plans in detail">
                  @foreach($normalizedPlans as $index => $np)
                    <button
                      type="button"
                      class="spotlight-tab {{ $index === 0 ? 'is-active' : '' }}"
                      role="tab"
                      aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                      data-spotlight-plan="{{ $np['key'] }}"
                      data-plan-category="{{ $np['category'] }}"
                      title="{{ $np['name'] }}"
                    >{{ $np['shortTab'] }}</button>
                  @endforeach
                </div>
              </div>

              <div>
                <div class="spotlight-figure-row">
                  <div>
                    <span class="spotlight-entry-amount" id="spotlightEntry">{{ $firstPlan['entry'] }}</span>
                    <span class="spotlight-entry-sub">min</span>
                  </div>
                  <span class="spotlight-yield-pill" id="spotlightYield">{{ $firstPlan['yieldBadge'] }}</span>
                </div>
                <a href="{{ $firstPlan['ctaUrl'] }}" class="spotlight-cta" id="spotlightCtaBtn">
                  <span id="spotlightCtaText">{{ $firstPlan['ctaText'] }}</span>
                  <span aria-hidden="true">→</span>
                </a>
              </div>
            </div>

            <div class="plan-spotlight-right">
              <div class="spotlight-media-preview">
                <img
                  id="spotlightPlanImage"
                  class="spotlight-media-img"
                  src="{{ $firstPlan['imageUrl'] }}"
                  alt="{{ $firstPlan['name'] }}"
                  onerror="this.onerror=null; this.src='{{ $firstPlan['fallbackImageUrl'] }}';"
                />
                <div class="spotlight-media-overlay" aria-hidden="true"></div>
                <span
                  id="spotlightMediaCategory"
                  class="spotlight-media-badge {{ $firstPlan['isTruck'] ? 'is-truck' : 'is-crypto' }}"
                >{{ $firstPlan['categoryLabel'] }}</span>
              </div>

              <div class="spotlight-right-head">
                <h3 class="spotlight-right-title" id="spotlightRightTitle">{{ $firstPlan['rightTitle'] }}</h3>
                <span class="spotlight-right-tag" id="spotlightRightTag">{{ $firstPlan['rightTag'] }}</span>
              </div>
              <p class="spotlight-right-copy" id="spotlightRightCopy">{{ $firstPlan['rightCopy'] }}</p>

              <h4 class="spotlight-included-title">Key Highlights</h4>
              <ul class="spotlight-included-list" id="spotlightIncludedList">
                @foreach($firstPlan['included'] as $itemText)
                  <li>
                    <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                    <span>{{ $itemText }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="plans-page-cta-row lp-reveal">
            <a href="{{ route('frontend.plans') }}" class="faq-help-link">
              <span>Explore Full Investment Plans &amp; Live ROI Calculator</span>
              <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </section>
      @endif

      <!-- Section 6: Dynamic Investor FAQs (Synced Live with Admin → Frontend Settings → FAQs) -->
      <section class="lp-section" id="faqs" aria-labelledby="faqs-heading">
        <div class="lp-container">
          <div class="faq-split">
            <div class="lp-reveal">
              <div class="faq-header">
                <h2 id="faqs-heading" class="lp-heading">
                  {{ $strata['faq_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['faq_heading_accent'] }}</span>
                </h2>
                <p class="lp-copy">{{ $strata['faq_intro'] }}</p>
              </div>

              <div class="faq-list" id="faqList">
                @if(isset($faqs) && count($faqs) > 0)
                  @foreach($faqs as $faq)
                    <div class="faq-item {{ $loop->first ? 'is-open' : '' }}">
                      <button type="button" class="faq-trigger" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-panel-{{ $faq->id }}">
                        <span>{{ $faq->question }}</span>
                        <span class="faq-plus" aria-hidden="true">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        </span>
                      </button>
                      <div class="faq-panel" id="faq-panel-{{ $faq->id }}">
                        <div class="faq-panel-inner">
                          <p class="faq-answer">{{ $faq->answer }}</p>
                        </div>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="faq-item is-open">
                    <button type="button" class="faq-trigger" aria-expanded="true" aria-controls="faq-panel-def-1">
                      <span>How does {{ $siteName }} generate consistent daily investment returns?</span>
                      <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                    </button>
                    <div class="faq-panel" id="faq-panel-def-1">
                      <div class="faq-panel-inner">
                        <p class="faq-answer">{{ $siteName }} deploys pooled vault liquidity across market-neutral cross-exchange arbitrage, institutional order-book market making, and automated basis hedging, settling earnings into investor balances on schedule.</p>
                      </div>
                    </div>
                  </div>

                  <div class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-def-2">
                      <span>How is my principal capital protected against exchange or market risk?</span>
                      <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                    </button>
                    <div class="faq-panel" id="faq-panel-def-2">
                      <div class="faq-panel-inner">
                        <p class="faq-answer">Client principal is ring-fenced in 1:1 segregated multi-signature cold vaults backed by real-time risk controls and strict zero-rehypothecation custody policies.</p>
                      </div>
                    </div>
                  </div>

                  <div class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-def-3">
                      <span>What is the minimum capital required to start investing?</span>
                      <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                    </button>
                    <div class="faq-panel" id="faq-panel-def-3">
                      <div class="faq-panel-inner">
                        <p class="faq-answer">You can get started immediately from {{ $firstPlan['min'] ?? ($currency . '100') }} on our {{ $firstPlan['name'] ?? 'entry' }} tier, with smooth scaling across all available investment plans inside your dashboard.</p>
                      </div>
                    </div>
                  </div>

                  <div class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-def-4">
                      <span>When and how can I withdraw my profits and principal?</span>
                      <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                    </button>
                    <div class="faq-panel" id="faq-panel-def-4">
                      <div class="faq-panel-inner">
                        <p class="faq-answer">Scheduled returns drop directly into your available balance and can be withdrawn or reinvested on demand via supported crypto wallets or payout methods.</p>
                      </div>
                    </div>
                  </div>
                @endif
              </div>

              <div class="faq-footer-cta">
                <span>{{ $strata['faq_cta_prompt'] }}</span>
                <a href="{{ route('contact') }}" class="faq-help-link">
                  {{ $strata['faq_cta_link_text'] }} <span aria-hidden="true">→</span>
                </a>
              </div>
            </div>

            <div class="faq-visual lp-reveal" aria-hidden="true">
              <div class="faq-visual-glow"></div>
              <div id="floatingCubeStage" class="faq-visual-frame fc-stage" data-theme="dark" role="img" aria-label="Dual rotating 3D dot-matrix floating cubes">
                <div class="fc-canvas-wrap" data-fc-stack>
                  <canvas class="fc-canvas" data-fc-canvas></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
@endsection

@section('scripts')
<script>
  window.STRATA_CONFIG = Object.assign(window.STRATA_CONFIG || {}, {
    plans: @json($spotlightJson)
  });
</script>
@endsection
