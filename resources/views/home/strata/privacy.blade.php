@extends('home.strata.layout')

@section('title', 'Privacy Policy — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $contactEmail = $settings->contact_email ?? ('support@' . request()->getHost());
    $hasCustomPolicy = isset($terms) && !empty(trim(strip_tags((string) ($terms->description ?? ''))));
@endphp
<main class="strata-inner-main">
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Privacy Policy</span>
      </div>
      <h1 class="strata-page-title">
        Privacy <span class="lp-heading-accent">Policy</span>
      </h1>
      <p class="strata-page-lead">
        How {{ $siteName }} collects, encrypts, and safeguards your personal and financial account data.
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <div class="strata-glass-panel strata-prose">
        @if($hasCustomPolicy)
          {!! $terms->description !!}
        @else
          <h3>1. Information We Collect</h3>
          <p>{{ $siteName }} collects only the information necessary to operate your investor account securely, verify identity where required, process deposits and withdrawals, and provide responsive customer support.</p>

          <h3>2. Encryption &amp; Data Protection</h3>
          <p>All personal information, authentication credentials, and wallet payout records are protected using modern encryption in transit (TLS 1.3) and at rest (AES-256), with strict access controls.</p>

          <h3>3. Zero Third-Party Data Brokerage</h3>
          <p>We never sell, rent, or trade investor personal information to third-party advertisers or data brokers. Data is shared only where strictly required to execute requested transactions or satisfy lawful regulatory obligations.</p>

          <h3>4. Functional Cookies &amp; Theme Preferences</h3>
          <p>We use essential session storage to maintain secure sign-in sessions, CSRF protection, and your preferred Dark/Light visual theme.</p>

          <h3>5. Privacy Requests</h3>
          <p>To request an export, correction, or deletion of your personal data, please email <a href="mailto:{{ $contactEmail }}" style="color: var(--ai-sup);">{{ $contactEmail }}</a>.</p>
        @endif
      </div>
    </div>
  </section>
</main>
@endsection
