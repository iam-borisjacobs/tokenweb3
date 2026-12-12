@extends('home.strata.layout')

@section('title', 'About ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
@endphp
<main class="strata-inner-main">
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>About Us</span>
      </div>
      <h1 class="strata-page-title">
        About <span class="lp-heading-accent">{{ $siteName }}</span>
      </h1>
      <p class="strata-page-lead">
        {{ $strata['pillars_intro'] }}
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <!-- Key Stats Strip -->
      <div class="strata-grid-3" style="margin-bottom: 32px;">
        <div class="strata-stat-card">
          <div class="strata-stat-num">{{ $strata['stat_1_value'] }}</div>
          <div class="strata-stat-lbl" style="text-transform: capitalize;">Assets {{ $strata['stat_1_label'] }}</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">{{ $strata['stat_2_value'] }}</div>
          <div class="strata-stat-lbl" style="text-transform: capitalize;">Automated {{ $strata['stat_2_label'] }}</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">{{ $strata['stat_3_value'] }}</div>
          <div class="strata-stat-lbl" style="text-transform: capitalize;">Infrastructure {{ $strata['stat_3_label'] }}</div>
        </div>
      </div>

      <!-- Institutional Narrative -->
      <div class="strata-glass-panel" style="margin-bottom: 32px;">
        <div class="strata-grid-2" style="align-items: center;">
          <div>
            <span class="spotlight-kicker" style="margin-bottom: 14px;">
              <span class="spotlight-kicker-dot" aria-hidden="true"></span>
              <span>Institutional Architecture</span>
            </span>
            <h2 class="lp-heading" style="font-size: clamp(26px, 3vw, 36px); margin-bottom: 16px;">
              Engineered for <span class="lp-heading-accent">Capital Preservation</span> &amp; Predictable Yield
            </h2>
            <p class="strata-card-p" style="margin-bottom: 14px;">
              {{ $strata['platform_para_1'] }}
            </p>
            <p class="strata-card-p">
              {{ $strata['platform_para_2'] }}
            </p>
          </div>
          <div class="strata-grid-2" style="gap: 14px;">
            <div class="strata-stat-card">
              <h3 class="strata-card-h3" style="font-size: 16px;">1:1 Segregated Vaults</h3>
              <p class="strata-card-p" style="font-size: 13.5px;">Client funds are never commingled or rehypothecated into directional bets.</p>
            </div>
            <div class="strata-stat-card">
              <h3 class="strata-card-h3" style="font-size: 16px;">Market-Neutral Engine</h3>
              <p class="strata-card-p" style="font-size: 13.5px;">Algorithmic liquidity routing harvests cross-venue spreads regardless of market direction.</p>
            </div>
            <div class="strata-stat-card">
              <h3 class="strata-card-h3" style="font-size: 16px;">Automated Distributions</h3>
              <p class="strata-card-p" style="font-size: 13.5px;">Returns credit automatically on each plan schedule with transparent reporting.</p>
            </div>
            <div class="strata-stat-card">
              <h3 class="strata-card-h3" style="font-size: 16px;">24/7 Investor Desk</h3>
              <p class="strata-card-p" style="font-size: 13.5px;">Global support specialists assisting with custody, wallets, and allocations.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Core Pillars -->
      <div class="strata-grid-3">
        <div class="strata-glass-panel">
          <span class="pillar-num" style="display:block; margin-bottom:10px;">01.</span>
          <h3 class="strata-card-h3">{{ $strata['pillar_1_title'] }}</h3>
          <p class="strata-card-p">{{ $strata['pillar_1_desc'] }}</p>
        </div>
        <div class="strata-glass-panel">
          <span class="pillar-num" style="display:block; margin-bottom:10px;">02.</span>
          <h3 class="strata-card-h3">{{ $strata['pillar_2_title'] }}</h3>
          <p class="strata-card-p">{{ $strata['pillar_2_desc'] }}</p>
        </div>
        <div class="strata-glass-panel">
          <span class="pillar-num" style="display:block; margin-bottom:10px;">03.</span>
          <h3 class="strata-card-h3">{{ $strata['pillar_3_title'] }}</h3>
          <p class="strata-card-p">{{ $strata['pillar_3_desc'] }}</p>
        </div>
      </div>

      <div class="strata-cta-band">
        <div>
          <h3 class="strata-card-h3" style="font-size: 24px; margin-bottom: 6px;">Ready to deploy capital securely with {{ $siteName }}?</h3>
          <p class="strata-card-p">Open your account in minutes and explore active investment tiers inside the dashboard.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="lp-btn-violet">
            <span>{{ auth()->check() ? 'Open Dashboard' : $strata['hero_primary_cta'] }}</span>
            <span aria-hidden="true">→</span>
          </a>
          <a href="{{ route('contact') }}" class="lp-link-ghost" style="padding: 12px 18px;">Contact Desk</a>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
