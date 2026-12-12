@extends('home.strata.layout')

@section('title', 'Platform & Services — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $currency = $settings->currency ?? '$';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
    $planActionUrl = auth()->check() ? route('mplans') : route('register');
    $mod = is_array($settings->modules ?? null) ? $settings->modules : [];
    $showCryptoPlans = !array_key_exists('investment_crypto', $mod) || !empty($mod['investment_crypto']);
    $showTruckPlans = !empty($mod['investment_truck']);
    $rawPlans = isset($mplans) && $mplans->count() > 0 ? $mplans : collect([]);
    $activePlans = $rawPlans->filter(function ($p) use ($showCryptoPlans, $showTruckPlans) {
        $isTruck = method_exists($p, 'isTruck') ? $p->isTruck() : (strtolower($p->category ?? '') === 'truck');
        return $isTruck ? $showTruckPlans : $showCryptoPlans;
    })->values();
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
        <div style="margin-bottom: 24px;">
          <h2 class="lp-heading" style="font-size: clamp(26px, 3.2vw, 38px); margin-bottom: 10px;">
            Active <span class="lp-heading-accent">Investment Tiers</span>
          </h2>
          <p class="lp-copy">{{ $strata['plans_intro'] }}</p>
        </div>

        <div class="plans-grid">
          @foreach($activePlans as $idx => $p)
            @php
              $tierOrder = ['bronze', 'silver', 'gold', 'diamond'];
              $tierKey = $tierOrder[$idx % 4];
              $isPct = strtolower($p->increment_type ?? 'Percentage') === 'percentage';
              $rateDisp = $isPct ? ('+' . rtrim(rtrim((string) $p->increment_amount, '0'), '.') . '%') : ('+' . $currency . number_format((float) $p->increment_amount));
            @endphp
            <article class="plan-card plan-card--{{ $tierKey }} {{ $idx === 2 ? 'is-featured-plan' : '' }}">
              <div class="plan-body" style="padding-top: 24px;">
                <h3 class="plan-name">{{ $p->name }}</h3>
                <div class="plan-return">
                  <span class="plan-return-rate">{{ $rateDisp }}</span>
                  <span class="plan-return-period">/ {{ $p->increment_interval ?: 'Daily' }}</span>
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
                    <span><strong>Duration:</strong> {{ $p->expiration }}</span>
                  </li>
                  <li class="plan-spec-item">
                    <span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span>
                    <span><strong>Principal:</strong> 100% Protected</span>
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
