@extends('home.strata.layout')

@section('title', 'Contact Support — ' . ($settings->site_name ?? 'Vestara Capital'))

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
        <span>Contact Us</span>
      </div>
      <h1 class="strata-page-title">
        Connect With <span class="lp-heading-accent">{{ $siteName }}</span>
      </h1>
      <p class="strata-page-lead">
        Reach our 24/7 investor desk for onboarding assistance, institutional allocations, custody inquiries, or account support.
      </p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      @if(session('success'))
        <div class="strata-alert strata-alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="strata-alert strata-alert-error">{{ session('error') }}</div>
      @endif

      <!-- Contact Channel Cards -->
      <div class="strata-grid-3" style="margin-bottom: 32px;">
        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><polyline points="22,6 12,13 2,6"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Official Email</h3>
          <p class="strata-card-p" style="margin-bottom: 12px;">Direct communication with our investor support &amp; compliance team.</p>
          <a href="mailto:{{ $contactEmail }}" style="color: var(--ai-sup); font-weight: 600; font-size: 14.5px; word-break: break-all;">{{ $contactEmail }}</a>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </div>
          <h3 class="strata-card-h3">Direct Desk &amp; Messaging</h3>
          <p class="strata-card-p" style="margin-bottom: 12px;">Speak with an advisor via phone, WhatsApp, or Telegram.</p>
          <div style="display: flex; flex-direction: column; gap: 6px; font-size: 14px;">
            @if(!empty($settings->phone))
              <a href="tel:{{ $settings->phone }}" style="color: var(--ai-sup); font-weight: 600;">{{ $settings->phone }}</a>
            @endif
            @if(!empty($settings->whatsapp_number))
              <a href="{{ $settings->getWhatsAppUrl() }}" target="_blank" rel="noopener noreferrer" style="color: var(--ai-sup); font-weight: 500;">WhatsApp Live Support →</a>
            @endif
            @if(!empty($settings->telegram_username))
              <a href="{{ $settings->getTelegramUrl() }}" target="_blank" rel="noopener noreferrer" style="color: var(--ai-sup); font-weight: 500;">Telegram Channel →</a>
            @endif
          </div>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          </div>
          <h3 class="strata-card-h3">Global Headquarters</h3>
          <p class="strata-card-p">{{ $settings->location ?: 'Global Institutional Operations — 24/7 Worldwide Coverage' }}</p>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="strata-glass-panel">
        <h2 class="lp-heading" style="font-size: 28px; margin-bottom: 8px;">Send an <span class="lp-heading-accent">Inquiry</span></h2>
        <p class="strata-card-p" style="margin-bottom: 24px;">Fill in your details below and our support desk will reply promptly.</p>

        <form action="{{ route('contact.send') }}" method="POST" class="strata-form-grid">
          @csrf
          <div class="strata-field">
            <label class="strata-label" for="contact_name">Full Name</label>
            <input type="text" id="contact_name" name="name" class="strata-input" placeholder="Your full name" required />
          </div>
          <div class="strata-field">
            <label class="strata-label" for="contact_email">Email Address</label>
            <input type="email" id="contact_email" name="email" class="strata-input" placeholder="you@example.com" required />
          </div>
          <div class="strata-field strata-field-full">
            <label class="strata-label" for="contact_subject">Subject</label>
            <input type="text" id="contact_subject" name="subject" class="strata-input" placeholder="Investment inquiry, custody question, or account support" required />
          </div>
          <div class="strata-field strata-field-full">
            <label class="strata-label" for="contact_message">Message</label>
            <textarea id="contact_message" name="message" class="strata-textarea" placeholder="Tell us how we can assist you..." required></textarea>
          </div>
          <div class="strata-field-full">
            <button type="submit" class="lp-btn-violet">
              <span>Transmit Inquiry</span>
              <span aria-hidden="true">→</span>
            </button>
          </div>
        </form>
      </div>

      @if(!empty($settings->map_iframe))
        <div class="strata-glass-panel" style="margin-top: 28px; padding: 14px; overflow: hidden;">
          {!! $settings->map_iframe !!}
        </div>
      @endif
    </div>
  </section>
</main>
@endsection
