@extends('home.strata.layout')

@section('title', 'Platform & Services — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $currency = $settings->currency ?? '$';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
    $planActionUrl = auth()->check() ? route('mplans') : route('register');
    $rawPlans = (isset($mplans) && $mplans->count() > 0)
        ? $mplans
        : ((isset($plans) && $plans->count() > 0) ? $plans : collect([]));
    $activePlans = \App\Models\Plans::filterForFrontend($rawPlans, $settings);
    $cryptoCount = $activePlans->filter(fn($p) => !$p->isTruck())->count();
    $truckCount = $activePlans->filter(fn($p) => $p->isTruck())->count();
    $hasBothCategories = ($cryptoCount > 0 && $truckCount > 0);
    $hasOnlyTruckPlans = ($truckCount > 0 && $cryptoCount === 0);

    $defaultPlansIntro = \App\Models\Settings::getStrataDefaults($siteName)['plans_intro'];
    $servicesPlansIntro = $strata['plans_intro'] ?? $defaultPlansIntro;
    if ($servicesPlansIntro === $defaultPlansIntro) {
        if ($hasOnlyTruckPlans) {
            $servicesPlansIntro = 'Asset-backed commercial trucking and logistics investment packages built for automated recurring payouts and 100% protected principal.';
        } elseif ($hasBothCategories) {
            $servicesPlansIntro = 'Structured Web3 crypto vaults and commercial fleet asset packages built for automated recurring returns and segregated principal protection.';
        }
    }
@endphp
<main class="strata-inner-main">
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Platform &amp; Services</span>
      </div>
      <h1 class="strata-page-title">
        Platform <span class="lp-heading-accent">Capabilities</span> &amp; Services
      </h1>
      <p class="strata-page-lead">
        {{ $strata['platform_para_1'] }}
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <div class="strata-grid-3" style="margin-bottom: 48px;">
        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Algorithmic Cross-Market Arbitrage</h3>
          <p class="strata-card-p">High-frequency order routing captures bid-ask inefficiencies across global tier-1 exchanges with market-neutral exposure.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          </div>
          <h3 class="strata-card-h3">{{ $strata['feature_1_title'] }}</h3>
          <p class="strata-card-p">{{ $strata['feature_1_desc'] }}</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
          </div>
          <h3 class="strata-card-h3">{{ $strata['feature_2_title'] }}</h3>
          <p class="strata-card-p">{{ $strata['feature_2_desc'] }}</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          </div>
          <h3 class="strata-card-h3">1:1 Segregated Reserve Protection</h3>
          <p class="strata-card-p">Every investor vault is cryptographically isolated with zero custodial leverage and transparent reserve tracking.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          </div>
          <h3 class="strata-card-h3">Multi-Asset Web3 Connectivity</h3>
          <p class="strata-card-p">Seamless deposits, wallet connections, and rapid payouts supporting BTC, ETH, USDT, SOL, and major rails.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
          </div>
          <h3 class="strata-card-h3">24/7 Dedicated Advisory Desk</h3>
          <p class="strata-card-p">Direct investor support via live chat, email, and priority channels for account setup and institutional guidance.</p>
        </div>
      </div>

      @if($activePlans->count() > 0)
        <div class="plans-header-row" style="margin-bottom: 24px;">
          <div class="plans-header" style="margin-bottom: 0;">
            <h2 class="lp-heading" style="font-size: clamp(26px, 3.2vw, 38px); margin-bottom: 10px;">
              Active <span class="lp-heading-accent">Investment Tiers</span>
            </h2>
            <p class="lp-copy">{{ $servicesPlansIntro }}</p>
          </div>

          @if($hasBothCategories)
            <div class="plans-filter-bar" role="tablist" aria-label="Filter investment plans by category">
              <button type="button" class="plans-filter-btn is-active" data-plan-filter="all" role="tab" aria-selected="true">
                <span>All Plans</span>
                <span class="plans-filter-count">{{ $activePlans->count() }}</span>
              </button>
              <button type="button" class="plans-filter-btn" data-plan-filter="crypto" role="tab" aria-selected="false">
                <svg class="plans-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5h4a1.5 1.5 0 0 1 0 3h-4v-3zm0 3h4.5a1.5 1.5 0 0 1 0 3H9.5v-3z"></path></svg>
                <span>Crypto &amp; Trading</span>
                <span class="plans-filter-count">{{ $cryptoCount }}</span>
              </button>
              <button type="button" class="plans-filter-btn" data-plan-filter="truck" role="tab" aria-selected="false">
                <svg class="plans-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13" rx="1"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                <span>Trucking &amp; Assets</span>
                <span class="plans-filter-count">{{ $truckCount }}</span>
              </button>
            </div>
          @endif
        </div>

        <div class="plans-grid" data-plans-grid data-visible-count="{{ $activePlans->count() }}">
          @foreach($activePlans as $idx => $p)
            @php
              $isTruckPlan = method_exists($p, 'isTruck') ? $p->isTruck() : (strtolower((string) ($p->category ?? '')) === 'truck');
              $tierOrder = ['bronze', 'silver', 'gold', 'diamond'];
              $tierTags = ['bronze' => 'Retail Pro', 'silver' => 'Growth Alpha', 'gold' => 'Institutional', 'diamond' => 'VIP Sovereign'];
              $nameLower = strtolower($p->name ?? '');
              if ($isTruckPlan) {
                  $tierKey = 'truck';
                  $tagLabel = 'Trucking & Assets';
              } elseif (str_contains($nameLower, 'diamond') || str_contains($nameLower, 'vip') || str_contains($nameLower, 'sovereign')) {
                  $tierKey = 'diamond';
                  $tagLabel = $tierTags['diamond'];
              } elseif (str_contains($nameLower, 'gold') || str_contains($nameLower, 'institutional') || str_contains($nameLower, 'pro')) {
                  $tierKey = 'gold';
                  $tagLabel = $tierTags['gold'];
              } elseif (str_contains($nameLower, 'silver') || str_contains($nameLower, 'growth')) {
                  $tierKey = 'silver';
                  $tagLabel = $tierTags['silver'];
              } elseif (str_contains($nameLower, 'bronze') || str_contains($nameLower, 'starter') || str_contains($nameLower, 'basic')) {
                  $tierKey = 'bronze';
                  $tagLabel = $tierTags['bronze'];
              } else {
                  $tierKey = $tierOrder[$idx % 4];
                  $tagLabel = $tierTags[$tierKey];
              }
              $rateDisp = \App\Models\Plans::formatRateDisplay($p, $currency);
              $intervalDisp = $p->increment_interval ?: 'Daily';
              $durationDisp = $p->expiration ?: '7 Days';
              $isFeatured = (!$isTruckPlan && $tierKey === 'gold') || ($activePlans->count() >= 3 && $idx === 2 && !$activePlans->contains(fn($x) => str_contains(strtolower($x->name ?? ''), 'gold')));
            @endphp
            <article
              class="plan-card plan-card--{{ $tierKey }} {{ $isTruckPlan ? 'plan-card--truck' : 'plan-card--crypto' }} {{ $isFeatured ? 'is-featured-plan' : '' }}"
              data-plan-card="plan-{{ $p->id }}"
              data-plan-category="{{ $isTruckPlan ? 'truck' : 'crypto' }}"
            >
              <div class="plan-banner plan-banner--photo">
                <img
                  class="plan-banner-img"
                  src="{{ $p->image_url }}"
                  alt="{{ $p->name }}"
                  loading="lazy"
                  onerror="this.onerror=null; this.src='{{ $p->fallback_image_url }}';"
                />
                <div class="plan-banner-overlay" aria-hidden="true"></div>
                <span class="plan-tier-badge plan-tier-badge--{{ $tierKey }}">
                  @if($isTruckPlan)
                    <svg class="plan-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="15" height="12" rx="1"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.2"></circle><circle cx="18.5" cy="18.5" r="2.2"></circle></svg>
                  @endif
                  <span>{{ $tagLabel }}</span>
                </span>
                <span class="plan-duration-badge">
                  <svg class="plan-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15.5 14"></polyline></svg>
                  <span>{{ $durationDisp }}</span>
                </span>
              </div>

              <div class="plan-body">
                <h3 class="plan-name">{{ $p->name }}</h3>
                <div class="plan-return">
                  <span class="plan-return-rate">{{ $rateDisp }}</span>
                  <span class="plan-return-period">/ {{ $intervalDisp }}</span>
                </div>
                <div class="plan-capital-box">
                  <div class="plan-capital-row">
                    <span class="plan-capital-label">Min Capital:</span>
                    <span class="plan-capital-val">{{ $currency }}{{ number_format((float) $p->min_price) }}</span>
                  </div>
                  <div class="plan-capital-row">
                    <span class="plan-capital-label">Max Capital:</span>
                    <span class="plan-capital-val">{{ $currency }}{{ number_format((float) $p->max_price) }}</span>
                  </div>
                </div>
                <ul class="plan-spec-list">
                  <li class="plan-spec-item">
                    <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                    <span><strong>Duration:</strong> {{ $durationDisp }}</span>
                  </li>
                  <li class="plan-spec-item">
                    <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                    <span><strong>Principal:</strong> 100% Protected</span>
                  </li>
                  <li class="plan-spec-item">
                    <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                    <span><strong>{{ $intervalDisp }} {{ $isTruckPlan ? 'Payouts' : 'Drops' }}:</strong> Fully Automated</span>
                  </li>
                </ul>
                <div class="plan-cta-btn">
                  <a href="{{ $planActionUrl }}">Start With {{ $currency }}{{ number_format((float) $p->min_price) }}</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>
</main>
@endsection
