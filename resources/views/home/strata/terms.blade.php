@extends('home.strata.layout')

@section('title', 'Terms of Service — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $contactEmail = $settings->contact_email ?? ('support@' . request()->getHost());
@endphp
<main class="strata-inner-main">
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Terms of Service</span>
      </div>
      <h1 class="strata-page-title">
        Terms of <span class="lp-heading-accent">Service</span>
      </h1>
      <p class="strata-page-lead">
        These Terms govern your access to {{ $siteName }}'s digital asset investment platform, client dashboard, and vault services.
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <div class="strata-glass-panel strata-prose">
        <h3>1. Acceptance of Terms</h3>
        <p>By registering an account, funding a wallet, or participating in any investment plan on {{ $siteName }}, you agree to be bound by these Terms of Service and all applicable operational policies.</p>

        <h3>2. Eligibility &amp; Account Verification</h3>
        <p>You confirm that you are of legal age in your jurisdiction and that all information provided during registration and identity verification (KYC) is accurate and complete. {{ $siteName }} reserves the right to request verification documentation to maintain compliance.</p>

        <h3>3. Custody &amp; Capital Allocations</h3>
        <p>Digital assets deposited into {{ $siteName }} are held within segregated custody architecture and allocated strictly according to the investment plan you select inside your authenticated client portal.</p>

        <h3>4. Yield Distributions &amp; Withdrawals</h3>
        <p>Scheduled returns and principal unlocks are credited directly to your account balance according to each active package's published rate and duration. Withdrawal requests are processed to your designated payout destination subject to security and compliance checks.</p>

        <h3>5. Risk Disclosure</h3>
        <p>Digital asset markets involve price volatility and operational risks. Past performance does not guarantee future returns. Only allocate capital in line with your personal financial risk tolerance.</p>

        <h3>6. Contact</h3>
        <p>For questions regarding these Terms, contact our compliance desk at <a href="mailto:{{ $contactEmail }}" style="color: var(--ai-sup);">{{ $contactEmail }}</a>.</p>
      </div>
    </div>
  </section>
</main>
@endsection
