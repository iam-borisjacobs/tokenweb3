@extends('home.strata.layout')

@section('title', 'Vault Security & Asset Defense — ' . ($settings->site_name ?? 'Vestara Capital'))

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
        <span>Vault Security</span>
      </div>
      <h1 class="strata-page-title">
        Asset Defense &amp; <span class="lp-heading-accent">Vault Security</span>
      </h1>
      <p class="strata-page-lead">
        {{ $strata['pillar_2_desc'] }}
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <div class="strata-grid-2" style="margin-bottom: 32px;">
        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          </div>
          <h3 class="strata-card-h3">Zero Rehypothecation Custody</h3>
          <p class="strata-card-p">Deposited investor assets at {{ $siteName }} are strictly ring-fenced inside 1:1 segregated cold vaults. Client funds are never lent, leveraged, or commingled with corporate treasury.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Hardware Multi-Sig &amp; MPC</h3>
          <p class="strata-card-p">Threshold multi-party computation (MPC) shards cryptographic signing authority across geographically distributed air-gapped hardware modules, removing any single point of compromise.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Market-Neutral Execution Controls</h3>
          <p class="strata-card-p">Automated risk circuit breakers enforce strict collateral exposure limits and market-neutral spreads so capital remains shielded against directional volatility.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9 12l2 2 4-4"></path></svg>
          </div>
          <h3 class="strata-card-h3">Continuous Solvency &amp; Encryption</h3>
          <p class="strata-card-p">All web sessions, account records, and payout instructions are protected by TLS 1.3 transport encryption, AES-256 storage encryption, and two-factor authentication (2FA).</p>
        </div>
      </div>

      <div class="strata-cta-band">
        <div>
          <h3 class="strata-card-h3" style="font-size: 24px; margin-bottom: 6px;">Protect and grow your digital assets with {{ $siteName }}</h3>
          <p class="strata-card-p">Experience verifiable vault security and transparent automated payouts.</p>
        </div>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="lp-btn-violet">
          <span>{{ auth()->check() ? 'Open Dashboard' : $strata['hero_primary_cta'] }}</span>
          <span aria-hidden="true">→</span>
        </a>
      </div>
    </div>
  </section>
</main>
@endsection
