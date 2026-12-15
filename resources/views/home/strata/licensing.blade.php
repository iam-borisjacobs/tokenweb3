@extends('home.strata.layout')

@section('title', 'Licensing, Regulation & Compliance — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $contactEmail = $settings->contact_email ?? ('compliance@' . request()->getHost());
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
@endphp

<main class="strata-inner-main">
  <!-- Hero Page Banner -->
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Licensing &amp; Compliance</span>
      </div>
      <h1 class="strata-page-title">
        Licensing, <span class="lp-heading-accent">Regulation</span> &amp; Compliance
      </h1>
      <p class="strata-page-lead">
        {{ $siteName }} operates under strict institutional governance, 1:1 segregated custody policies, and international KYC/AML compliance frameworks designed to protect client capital at every layer.
      </p>

      <div class="strata-trust-pills" style="margin-top: 24px;">
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
          KYC / AML Enforced
        </span>
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          1:1 Segregated Client Reserves
        </span>
        <span class="strata-trust-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
          Continuous Audit Trail
        </span>
      </div>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <!-- Governance Metric Strip -->
      <div class="strata-grid-4" style="margin-bottom: 32px;">
        <div class="strata-stat-card">
          <div class="strata-stat-num">1:1</div>
          <div class="strata-stat-lbl">Ring-Fenced Reserve Ratio</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">0%</div>
          <div class="strata-stat-lbl">Client Asset Rehypothecation</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">AES-256</div>
          <div class="strata-stat-lbl">Encrypted Record Custody</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">24/7</div>
          <div class="strata-stat-lbl">Automated AML Risk Screening</div>
        </div>
      </div>

      <!-- 4 Core Regulatory Pillars -->
      <div class="strata-grid-2" style="margin-bottom: 32px;">
        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">KYC &amp; Counter-Terrorist Financing (AML/CTF)</h3>
          <p class="strata-card-p">
            All investor accounts undergo tiered identity verification (KYC) and ongoing transaction monitoring aligned with international FATF anti-money-laundering standards. Suspicious activity triggers automated compliance review before settlement.
          </p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          </div>
          <h3 class="strata-card-h3">Segregated Client Custody Mandate</h3>
          <p class="strata-card-p">
            Client deposits and accrued returns at {{ $siteName }} are maintained strictly separate from corporate operating accounts. Hardware multi-signature (MPC) custody prevents unilateral movement of vaulted assets.
          </p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Risk Governance &amp; Disclosure</h3>
          <p class="strata-card-p">
            Every structured package publishes clear minimum/maximum capital bounds, payout schedules, and contract durations upfront. Automated risk guardrails enforce counterparty and venue exposure caps around the clock.
          </p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9 12l2 2 4-4"></path></svg>
          </div>
          <h3 class="strata-card-h3">Data Protection &amp; Privacy Governance</h3>
          <p class="strata-card-p">
            Personal identity documents and financial records are encrypted in transit (TLS 1.3) and at rest (AES-256), governed by strict least-privilege access controls and zero third-party data brokerage policies.
          </p>
        </div>
      </div>

      <!-- Institutional Compliance Matrix -->
      <div class="strata-glass-panel" style="margin-bottom: 32px;">
        <div style="margin-bottom: 22px;">
          <span class="spotlight-kicker" style="margin-bottom: 12px;">
            <span class="spotlight-kicker-dot" aria-hidden="true"></span>
            <span>Governance Standards</span>
          </span>
          <h2 class="lp-heading" style="font-size: clamp(22px, 2.6vw, 32px); margin-bottom: 6px;">
            Operational <span class="lp-heading-accent">Compliance Controls</span>
          </h2>
          <p class="strata-card-p">Core safeguards enforced continuously across all investor accounts, vaults, and settlement rails.</p>
        </div>

        <div class="strata-compliance-list">
          <div class="strata-compliance-row">
            <div>
              <h4 class="strata-compliance-title">Identity &amp; Document Verification (KYC)</h4>
              <p class="strata-compliance-desc">Government ID verification and account ownership screening integrated directly inside the client portal.</p>
            </div>
            <span class="strata-status-pill is-verified">Enforced</span>
          </div>

          <div class="strata-compliance-row">
            <div>
              <h4 class="strata-compliance-title">Two-Factor Authentication (2FA) &amp; Session Security</h4>
              <p class="strata-compliance-desc">Multi-factor sign-in safeguards, IP anomaly tracking, and withdrawal confirmation controls protect every account.</p>
            </div>
            <span class="strata-status-pill is-verified">Active</span>
          </div>

          <div class="strata-compliance-row">
            <div>
              <h4 class="strata-compliance-title">Segregated Multi-Sig Vault Architecture</h4>
              <p class="strata-compliance-desc">Cold-storage custody separation with zero commingling of client principal and corporate treasury balances.</p>
            </div>
            <span class="strata-status-pill is-verified">Verified</span>
          </div>

          <div class="strata-compliance-row">
            <div>
              <h4 class="strata-compliance-title">Transparent Ledger &amp; Transaction Auditability</h4>
              <p class="strata-compliance-desc">Timestamped deposit, yield payout, and withdrawal records accessible 24/7 inside each investor's transaction history.</p>
            </div>
            <span class="strata-status-pill is-verified">Continuous</span>
          </div>
        </div>
      </div>

      <!-- Related Official Policy & Governance Documents -->
      <div class="strata-grid-3">
        <a href="{{ route('security') }}" class="strata-glass-panel strata-doc-card">
          <span class="strata-doc-kicker">Architecture</span>
          <h3 class="strata-card-h3">Vault Security &amp; Custody →</h3>
          <p class="strata-card-p">Inspect our MPC cold-storage design, zero-rehypothecation policy, and encryption standards.</p>
        </a>

        <a href="{{ route('terms') }}" class="strata-glass-panel strata-doc-card">
          <span class="strata-doc-kicker">Legal</span>
          <h3 class="strata-card-h3">Terms of Service →</h3>
          <p class="strata-card-p">Review account eligibility, custody agreements, payout terms, and risk disclosures.</p>
        </a>

        <a href="{{ route('privacy') }}" class="strata-glass-panel strata-doc-card">
          <span class="strata-doc-kicker">Privacy</span>
          <h3 class="strata-card-h3">Privacy Policy →</h3>
          <p class="strata-card-p">Learn how {{ $siteName }} protects, encrypts, and governs your personal and account information.</p>
        </a>
      </div>

      <!-- Compliance Desk CTA -->
      <div class="strata-cta-band">
        <div>
          <h3 class="strata-card-h3" style="font-size: 24px; margin-bottom: 6px;">Have a compliance or institutional onboarding question?</h3>
          <p class="strata-card-p">Reach our compliance desk directly at <strong style="color: var(--ink);">{{ $contactEmail }}</strong> or submit a formal inquiry.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a href="{{ route('contact') }}" class="lp-btn-violet">
            <span>Contact Compliance Desk</span>
            <span aria-hidden="true">→</span>
          </a>
          <a href="{{ route('frontend.plans') }}" class="lp-link-ghost" style="padding: 12px 18px;">View Investment Plans</a>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
