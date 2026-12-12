@extends('home.strata.layout')

@section('title', 'Investor FAQs — ' . ($settings->site_name ?? 'Vestara Capital'))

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
        <span>Investor FAQs</span>
      </div>
      <h1 class="strata-page-title">
        {{ $strata['faq_heading_prefix'] }} <span class="lp-heading-accent">{{ $strata['faq_heading_accent'] }}</span>
      </h1>
      <p class="strata-page-lead">{{ $strata['faq_intro'] }}</p>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <div class="faq-split">
        <div>
          <div class="faq-list" id="faqList">
            @if(isset($faqs) && count($faqs) > 0)
              @foreach($faqs as $faq)
                <div class="faq-item {{ $loop->first ? 'is-open' : '' }}">
                  <button type="button" class="faq-trigger" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-page-{{ $faq->id }}">
                    <span>{{ $faq->question }}</span>
                    <span class="faq-plus" aria-hidden="true">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    </span>
                  </button>
                  <div class="faq-panel" id="faq-page-{{ $faq->id }}">
                    <div class="faq-panel-inner">
                      <p class="faq-answer">{{ $faq->answer }}</p>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="faq-item is-open">
                <button type="button" class="faq-trigger" aria-expanded="true">
                  <span>How does {{ $siteName }} generate consistent daily investment returns?</span>
                  <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                </button>
                <div class="faq-panel"><div class="faq-panel-inner"><p class="faq-answer">{{ $siteName }} deploys liquidity across market-neutral cross-exchange arbitrage and institutional liquidity routing, crediting scheduled yields directly into investor accounts.</p></div></div>
              </div>
              <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false">
                  <span>How is my capital protected?</span>
                  <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                </button>
                <div class="faq-panel"><div class="faq-panel-inner"><p class="faq-answer">Deposited capital is stored in 1:1 segregated multi-signature cold vaults with strict zero-rehypothecation controls and real-time reserve monitoring.</p></div></div>
              </div>
              <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false">
                  <span>How fast are withdrawals processed?</span>
                  <span class="faq-plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
                </button>
                <div class="faq-panel"><div class="faq-panel-inner"><p class="faq-answer">Withdrawals are routed rapidly through automated crypto and settlement rails directly to your designated wallet address.</p></div></div>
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

        <div class="faq-visual" aria-hidden="true">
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
</main>
@endsection
