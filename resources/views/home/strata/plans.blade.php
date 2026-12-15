@extends('home.strata.layout')

@section('title', 'Investment Plans — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $currency = $settings->currency ?? '$';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
    $planActionUrl = auth()->check() ? route('mplans') : route('register');

    $rawPlans = (isset($mplans) && $mplans->count() > 0)
        ? $mplans
        : ((isset($plans) && $plans->count() > 0) ? $plans : collect([]));

    $displayPlans = \App\Models\Plans::filterForFrontend($rawPlans, $settings);

    $tierPresets = [
        'bronze' => ['tag' => 'Retail Pro'],
        'silver' => ['tag' => 'Growth Alpha'],
        'gold' => ['tag' => 'Institutional'],
        'diamond' => ['tag' => 'VIP Sovereign'],
    ];
    $tierOrder = ['bronze', 'silver', 'gold', 'diamond'];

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
            'name' => $p->name,
            'shortTab' => $shortTabName,
            'tag' => $tagLabel,
            'rate' => $rateDisplay,
            'rawAmount' => (float) ($p->increment_amount ?? 0),
            'incrementType' => strtolower((string) ($p->increment_type ?? 'percentage')),
            'interval' => $intervalDisplay,
            'minRaw' => (float) ($p->min_price ?? 100),
            'maxRaw' => (float) ($p->max_price ?? 50000),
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
    $calculatorJson = [];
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

        $calculatorJson[] = [
            'key' => $np['key'],
            'name' => $np['name'],
            'tag' => $np['tag'],
            'category' => $np['category'],
            'categoryLabel' => $np['categoryLabel'],
            'isTruck' => $np['isTruck'],
            'min' => $np['minRaw'],
            'max' => $np['maxRaw'],
            'rate' => $np['rawAmount'],
            'rateDisplay' => $np['rate'],
            'incrementType' => $np['incrementType'],
            'interval' => $np['interval'],
            'duration' => $np['duration'],
            'gift' => $np['gift'],
            'imageUrl' => $np['imageUrl'],
            'fallbackImageUrl' => $np['fallbackImageUrl'],
        ];
    }

    $firstPlan = $normalizedPlans[0] ?? null;
    $minCapitalAll = !empty($calculatorJson) ? min(array_column($calculatorJson, 'min')) : 100;
    $maxCapitalAll = !empty($calculatorJson) ? max(array_column($calculatorJson, 'max')) : 150000;
@endphp

<main class="strata-inner-main">
  <!-- Hero Page Banner -->
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Investment Plans</span>
      </div>
      <h1 class="strata-page-title">
        {{ $strata['plans_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['plans_heading_accent'] }}</span>
      </h1>
      <p class="strata-page-lead">{{ $plansIntroText }}</p>

      <div class="strata-trust-pills" style="margin-top: 24px;">
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
          100% Protected Principal
        </span>
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          Automated Scheduled Payouts
        </span>
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
          Entry From {{ $currency }}{{ number_format((float) $minCapitalAll) }}
        </span>
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          {{ count($normalizedPlans) }} Active {{ count($normalizedPlans) === 1 ? 'Package' : 'Packages' }}
        </span>
      </div>
    </div>
  </section>

  <!-- Active Investment Plans Grid + Spotlight -->
  <section class="strata-inner-section" id="investment-plans">
    <div class="lp-container">
      @if(!empty($normalizedPlans) && $firstPlan)
        @if($hasBothCategories)
          <div class="plans-header-row" style="margin-bottom: 28px;">
            <div>
              <h2 class="lp-heading" style="font-size: clamp(22px, 2.6vw, 32px); margin-bottom: 6px;">
                Choose Your <span class="lp-heading-accent">Allocation Class</span>
              </h2>
              <p class="strata-card-p">Filter between digital asset yield packages and commercial fleet investments.</p>
            </div>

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
          </div>
        @endif

        <!-- Synced Plan Cards -->
        <div class="plans-grid" data-plans-grid data-visible-count="{{ count($normalizedPlans) }}">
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
        <div class="plan-spotlight" aria-live="polite" style="margin-top: 32px;">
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

        <!-- Interactive ROI Yield Calculator (Live DB Plan Sync) -->
        <div class="strata-glass-panel strata-roi-panel" id="roiCalculator" style="margin-top: 38px;">
          <div class="strata-roi-grid">
            <div class="strata-roi-controls">
              <span class="spotlight-kicker" style="margin-bottom: 14px;">
                <span class="spotlight-kicker-dot" aria-hidden="true"></span>
                <span>Live Yield Estimator</span>
              </span>
              <h2 class="lp-heading" style="font-size: clamp(24px, 2.8vw, 34px); margin-bottom: 10px;">
                Simulate Your <span class="lp-heading-accent">Projected Returns</span>
              </h2>
              <p class="strata-card-p" style="margin-bottom: 24px;">
                Select any active investment package and adjust your capital allocation to preview scheduled payouts and total maturity value.
              </p>

              <div class="strata-field" style="margin-bottom: 18px;">
                <label class="strata-label" for="roiPlanSelect">Select Active Package</label>
                <select id="roiPlanSelect" class="strata-input strata-select">
                  @foreach($normalizedPlans as $np)
                    <option value="{{ $np['key'] }}">
                      {{ $np['name'] }} ({{ $np['rate'] }} / {{ $np['interval'] }} · {{ $np['min'] }} – {{ $np['max'] }})
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="strata-field" style="margin-bottom: 14px;">
                <div class="strata-roi-label-row">
                  <label class="strata-label" for="roiAmountInput">Allocation Amount ({{ $currency }})</label>
                  <span class="strata-roi-range-hint" id="roiRangeHint">Range: {{ $firstPlan['min'] }} – {{ $firstPlan['max'] }}</span>
                </div>
                <input
                  type="number"
                  id="roiAmountInput"
                  class="strata-input"
                  inputmode="decimal"
                  value="{{ $firstPlan['minRaw'] }}"
                  min="{{ $firstPlan['minRaw'] }}"
                  max="{{ $firstPlan['maxRaw'] }}"
                  step="any"
                />
              </div>

              <input
                type="range"
                id="roiAmountSlider"
                class="strata-roi-slider"
                min="{{ $firstPlan['minRaw'] }}"
                max="{{ $firstPlan['maxRaw'] }}"
                step="50"
                value="{{ $firstPlan['minRaw'] }}"
                aria-label="Allocation amount slider"
              />

              <div class="strata-roi-presets" id="roiPresets"></div>
            </div>

            <!-- Live Projection Result Card -->
            <div class="strata-roi-result">
              <div class="strata-roi-media">
                <img
                  id="roiPlanImage"
                  src="{{ $firstPlan['imageUrl'] }}"
                  alt="{{ $firstPlan['name'] }}"
                  onerror="this.onerror=null; this.src='{{ $firstPlan['fallbackImageUrl'] }}';"
                />
                <div class="spotlight-media-overlay" aria-hidden="true"></div>
                <span id="roiPlanBadge" class="spotlight-media-badge {{ $firstPlan['isTruck'] ? 'is-truck' : 'is-crypto' }}">
                  {{ $firstPlan['name'] }}
                </span>
              </div>

              <div class="strata-roi-metrics">
                <div class="strata-roi-metric">
                  <span class="strata-roi-metric-label" id="roiCycleLabel">Est. {{ $firstPlan['interval'] }} Payout</span>
                  <strong class="strata-roi-metric-val is-accent" id="roiCycleValue">—</strong>
                </div>
                <div class="strata-roi-metric">
                  <span class="strata-roi-metric-label">Contract Duration</span>
                  <strong class="strata-roi-metric-val" id="roiDurationValue">{{ $firstPlan['duration'] }}</strong>
                </div>
                <div class="strata-roi-metric">
                  <span class="strata-roi-metric-label">Net Profit Est.</span>
                  <strong class="strata-roi-metric-val is-accent" id="roiProfitValue">—</strong>
                </div>
                <div class="strata-roi-metric strata-roi-metric--total">
                  <span class="strata-roi-metric-label">Total Maturity Return</span>
                  <strong class="strata-roi-metric-val" id="roiTotalValue">—</strong>
                </div>
              </div>

              <a href="{{ $planActionUrl }}" class="spotlight-cta strata-roi-cta" style="margin-top: 18px;">
                <span>{{ auth()->check() ? 'Activate This Plan in Dashboard' : 'Create Account to Invest' }}</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </div>
        </div>
      @else
        <div class="strata-glass-panel" style="text-align: center; padding: 54px 28px;">
          <h3 class="strata-card-h3">Investment Packages Updating</h3>
          <p class="strata-card-p" style="max-width: 520px; margin: 0 auto 22px;">
            Active packages are currently being refreshed by our treasury desk. Contact our specialists or log in to your dashboard for custom institutional tiers.
          </p>
          <a href="{{ route('contact') }}" class="lp-btn-violet">Contact Investor Desk →</a>
        </div>
      @endif

      <!-- 3-Step How Allocations Work -->
      <div style="margin-top: 52px;">
        <div style="margin-bottom: 24px;">
          <h2 class="lp-heading" style="font-size: clamp(24px, 3vw, 34px); margin-bottom: 8px;">
            How <span class="lp-heading-accent">Capital Allocation</span> Works
          </h2>
          <p class="strata-card-p">From account onboarding to automated scheduled payouts in three transparent steps.</p>
        </div>

        <div class="strata-grid-3">
          <div class="strata-glass-panel">
            <span class="pillar-num" style="display:block; margin-bottom:10px;">01.</span>
            <h3 class="strata-card-h3">{{ $strata['step_1_title'] }}</h3>
            <p class="strata-card-p">{{ $strata['step_1_desc'] }}</p>
          </div>
          <div class="strata-glass-panel">
            <span class="pillar-num" style="display:block; margin-bottom:10px;">02.</span>
            <h3 class="strata-card-h3">{{ $strata['step_2_title'] }}</h3>
            <p class="strata-card-p">{{ $strata['step_2_desc'] }}</p>
          </div>
          <div class="strata-glass-panel">
            <span class="pillar-num" style="display:block; margin-bottom:10px;">03.</span>
            <h3 class="strata-card-h3">{{ $strata['step_3_title'] }}</h3>
            <p class="strata-card-p">{{ $strata['step_3_desc'] }}</p>
          </div>
        </div>
      </div>

      <!-- Bottom CTA Band -->
      <div class="strata-cta-band">
        <div>
          <h3 class="strata-card-h3" style="font-size: 24px; margin-bottom: 6px;">Need a bespoke institutional allocation?</h3>
          <p class="strata-card-p">Speak directly with our advisory desk for tailored custody terms, OTC onboarding, or fleet partnerships.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a href="{{ $planActionUrl }}" class="lp-btn-violet">
            <span>{{ auth()->check() ? 'Open Plan Terminal' : $strata['hero_primary_cta'] }}</span>
            <span aria-hidden="true">→</span>
          </a>
          <a href="{{ route('contact') }}" class="lp-link-ghost" style="padding: 12px 18px;">Contact Advisory Desk</a>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection

@section('scripts')
<script>
  window.STRATA_CONFIG = Object.assign(window.STRATA_CONFIG || {}, {
    plans: @json($spotlightJson),
    roiCalculator: {
      currency: @json($currency),
      plans: @json($calculatorJson)
    }
  });
</script>
@endsection
