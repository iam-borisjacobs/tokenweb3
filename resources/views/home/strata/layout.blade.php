@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $siteTitle = !empty($settings->site_title) ? $settings->site_title : 'Trust and Security in Web3 Crypto Investment';
    $siteDesc = !empty($settings->description) ? $settings->description : ($siteName . ' institutional Web3 digital asset investment and cold-vault custody platform.');
    $strata = isset($strata) && is_array($strata)
        ? $strata
        : ($settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName));

    $brandInitial = strtoupper(substr(trim($siteName), 0, 1) ?: 'V');
    $hasCustomLogo = !empty($settings->logo) && file_exists(base_path('storage/app/public/' . $settings->logo));
    $lightLogoUrl = $hasCustomLogo ? asset('storage/app/public/' . $settings->logo) : null;
    $hasCustomDarkLogo = !empty($settings->dark_logo) && file_exists(base_path('storage/app/public/' . $settings->dark_logo));
    $darkLogoUrl = $hasCustomDarkLogo ? asset('storage/app/public/' . $settings->dark_logo) : $lightLogoUrl;

    $strataCssVer = file_exists(base_path('themes/strata/assets/css/strata.css')) ? filemtime(base_path('themes/strata/assets/css/strata.css')) : time();
    $strataJsVer = file_exists(base_path('themes/strata/assets/js/strata.js')) ? filemtime(base_path('themes/strata/assets/js/strata.js')) : time();
    $metaImage = asset('temp/images/meta.png') . '?v=' . (file_exists(public_path('temp/images/meta.png')) ? filemtime(public_path('temp/images/meta.png')) : time());

    $socialFb = trim($strata['social_facebook'] ?? '');
    $socialLi = trim($strata['social_linkedin'] ?? '');
    $socialIg = trim($strata['social_instagram'] ?? '');
    $socialX = trim($strata['social_twitter'] ?? '');
    $socialTg = trim($strata['social_telegram'] ?? '');
    if ($socialTg === '' && !empty($settings->telegram_username)) {
        $socialTg = $settings->getTelegramUrl();
    }
    $socialWa = trim($strata['social_whatsapp'] ?? '');
    if ($socialWa === '' && !empty($settings->whatsapp_number)) {
        $socialWa = $settings->getWhatsAppUrl();
    }
    $hasAnySocial = ($socialFb !== '' || $socialLi !== '' || $socialIg !== '' || $socialX !== '' || $socialTg !== '' || $socialWa !== '');
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $siteName }} — @yield('title', $siteTitle)</title>
    <meta name="description" content="{{ $siteDesc }}" />
    <meta name="keywords" content="{{ $settings->keywords ?? 'crypto, web3, investment, vault custody, arbitrage, bitcoin, ethereum' }}" />
    <meta name="author" content="{{ $siteName }}" />

    <meta property="og:title" content="{{ $siteName }} — @yield('title', $siteTitle)" />
    <meta property="og:site_name" content="{{ $siteName }}" />
    <meta property="og:description" content="{{ $siteDesc }}" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ $metaImage }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="{{ $metaImage }}" />
    <meta name="theme-color" content="#0d0c11" />

    @if(!empty($settings->favicon))
      <link rel="shortcut icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/x-icon" />
      <link rel="apple-touch-icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" />
    @endif

    <link rel="preload" href="{{ asset('themes/strata/assets/fonts/orbitron-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="{{ asset('themes/strata/assets/fonts/dm-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="{{ asset('themes/strata/assets/fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />
    @hasSection('is_home')
      <link rel="preload" as="image" href="{{ asset('themes/strata/assets/media/hero-slabs.webp') }}" />
    @endif

    <script>
      (function () {
        try {
          var savedTheme = localStorage.getItem('strata-theme');
          var mode = (savedTheme === 'light' || savedTheme === 'dark' || savedTheme === 'system') ? savedTheme : 'system';
          var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          var resolvedTheme = mode === 'system' ? (prefersDark ? 'dark' : 'light') : mode;
          document.documentElement.setAttribute('data-theme-mode', mode);
          document.documentElement.setAttribute('data-theme', resolvedTheme);
          var metaTheme = document.querySelector('meta[name="theme-color"]');
          if (metaTheme) {
            metaTheme.setAttribute('content', resolvedTheme === 'light' ? '#f6f6fa' : '#0d0c11');
          }
        } catch (e) {}
        @hasSection('is_home')
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reduced && typeof Element !== 'undefined' && Element.prototype.animate) {
          document.documentElement.classList.add('strata-anim-pending');
        }
        @endif
      })();
    </script>

    <link rel="stylesheet" href="{{ asset('themes/strata/assets/css/strata.css') }}?v={{ $strataCssVer }}" />
    @yield('styles')
  </head>
  <body>
    @if(!empty($settings->tawk_to))
      {!! $settings->tawk_to !!}
    @endif

    <div class="bg-grid" aria-hidden="true"></div>
    <div class="bg-ambient" aria-hidden="true"></div>
    <canvas id="bubbleCanvas" class="bg-bubbles" aria-hidden="true"></canvas>

    @if(!View::hasSection('is_home'))
      <div class="strata-inner-header-wrap" id="top">
        <header class="strata-inner-header">
          @include('home.strata.partials.header-inner', ['isHomeHeader' => false])
        </header>
      </div>
    @endif

    @yield('content')

    <!-- Architectural Footer -->
    <div class="landing-sections" style="padding-top: 0;">
      <footer class="site-footer" aria-label="Site footer">
        <div class="site-footer-main">
          <svg class="footer-network-bg" viewBox="0 0 1440 360" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
            <g stroke="currentColor" stroke-width="0.9">
              <line x1="172" y1="36" x2="62" y2="210" opacity="0.45"></line>
              <line x1="172" y1="36" x2="464" y2="256" opacity="0.32"></line>
              <line x1="62" y1="210" x2="464" y2="256" opacity="0.36"></line>
              <line x1="464" y1="256" x2="624" y2="146" opacity="0.44"></line>
              <line x1="624" y1="146" x2="1062" y2="28" opacity="0.3"></line>
              <line x1="624" y1="146" x2="1008" y2="274" opacity="0.4"></line>
              <line x1="1062" y1="28" x2="1008" y2="274" opacity="0.34"></line>
              <line x1="1062" y1="28" x2="1264" y2="112" opacity="0.4"></line>
              <line x1="1008" y1="274" x2="1264" y2="112" opacity="0.35"></line>
              <line x1="1264" y1="112" x2="1418" y2="310" opacity="0.42"></line>
            </g>
            <g stroke="currentColor" stroke-width="1">
              <circle cx="172" cy="36" r="24" opacity="0.28"></circle>
              <circle cx="172" cy="36" r="10" opacity="0.45"></circle>
              <circle cx="62" cy="210" r="26" opacity="0.26"></circle>
              <circle cx="62" cy="210" r="11" opacity="0.42"></circle>
              <circle cx="464" cy="256" r="32" opacity="0.24"></circle>
              <circle cx="464" cy="256" r="14" opacity="0.42"></circle>
              <circle cx="624" cy="146" r="26" opacity="0.3"></circle>
              <circle cx="624" cy="146" r="11" opacity="0.46"></circle>
              <circle cx="1062" cy="28" r="22" opacity="0.28"></circle>
              <circle cx="1062" cy="28" r="9" opacity="0.44"></circle>
              <circle cx="1008" cy="274" r="28" opacity="0.26"></circle>
              <circle cx="1008" cy="274" r="12" opacity="0.42"></circle>
              <circle cx="1264" cy="112" r="26" opacity="0.28"></circle>
              <circle cx="1264" cy="112" r="11" opacity="0.46"></circle>
              <circle cx="1418" cy="310" r="28" opacity="0.26"></circle>
              <circle cx="1418" cy="310" r="12" opacity="0.44"></circle>
            </g>
          </svg>

          <div class="lp-container">
            <div class="footer-grid">
              <!-- Left Column: Brand + Tagline + Subscribe + Contact + Socials -->
              <div class="footer-brand-col">
                <a href="{{ route('home') }}" class="footer-brand" aria-label="{{ $siteName }} home">
                  @if($lightLogoUrl)
                    <img class="strata-footer-logo-img strata-logo-light" src="{{ $lightLogoUrl }}" alt="{{ $siteName }}">
                    <img class="strata-footer-logo-img strata-logo-dark" src="{{ $darkLogoUrl }}" alt="{{ $siteName }}" @if(!$hasCustomDarkLogo) style="filter: brightness(0.18);" @endif>
                  @else
                    <span class="footer-brand-tile" aria-hidden="true">{{ $brandInitial }}</span>
                    <span class="footer-brand-name">
                      {{ $siteName }}@if(!empty($strata['brand_badge_text']))<sup>{{ $strata['brand_badge_text'] }}</sup>@endif
                    </span>
                  @endif
                </a>

                <p class="footer-desc">{{ $strata['footer_description'] }}</p>

                @if(($strata['footer_newsletter_enabled'] ?? 'yes') === 'yes')
                  <form class="footer-subscribe" id="footerSubscribeForm" novalidate>
                    <label class="sr-only" for="footerEmailInput">Email address</label>
                    <input
                      id="footerEmailInput"
                      class="footer-subscribe-input"
                      type="email"
                      placeholder="{{ $strata['footer_newsletter_placeholder'] }}"
                      autocomplete="email"
                      required
                    />
                    <button type="submit" class="footer-subscribe-btn">
                      <span>{{ $strata['footer_newsletter_btn'] }}</span>
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                      </svg>
                    </button>
                  </form>
                  <p class="footer-sub-msg" id="footerSubMsg" role="status" aria-live="polite"></p>
                @endif

                @if(($strata['footer_show_contact'] ?? 'yes') === 'yes' && (!empty($settings->contact_email) || !empty($settings->phone) || !empty($settings->location)))
                  <div class="footer-contact-meta">
                    @if(!empty($settings->contact_email))
                      <a href="mailto:{{ $settings->contact_email }}" class="footer-contact-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span>{{ $settings->contact_email }}</span>
                      </a>
                    @endif
                    @if(!empty($settings->phone))
                      <a href="tel:{{ $settings->phone }}" class="footer-contact-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>{{ $settings->phone }}</span>
                      </a>
                    @endif
                    @if(!empty($settings->location))
                      <span class="footer-contact-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>{{ $settings->location }}</span>
                      </span>
                    @endif
                  </div>
                @endif

                @if($hasAnySocial)
                  <div class="footer-socials" aria-label="Social channels">
                    @if($socialFb !== '')
                      <a href="{{ $socialFb }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"></path></svg>
                      </a>
                    @endif
                    @if($socialLi !== '')
                      <a href="{{ $socialLi }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"></path></svg>
                      </a>
                    @endif
                    @if($socialIg !== '')
                      <a href="{{ $socialIg }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle></svg>
                      </a>
                    @endif
                    @if($socialX !== '')
                      <a href="{{ $socialX }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on X">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                      </a>
                    @endif
                    @if($socialTg !== '')
                      <a href="{{ $socialTg }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on Telegram">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.665 3.717l-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z"></path></svg>
                      </a>
                    @endif
                    @if($socialWa !== '')
                      <a href="{{ $socialWa }}" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="{{ $siteName }} on WhatsApp">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm5.82 14.07c-.24.68-1.41 1.31-1.95 1.39-.51.08-1.15.11-1.85-.12-.43-.14-.98-.32-1.69-.63-2.98-1.29-4.92-4.3-5.07-4.5-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.39-.44.52-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.96.3.15.5.22.57.35.07.12.07.72-.17 1.4z"></path></svg>
                      </a>
                    @endif
                  </div>
                @endif
              </div>

              <!-- Right 3-Column Link Directory -->
              <nav class="footer-cols" aria-label="Footer navigation">
                <div>
                  <h3 class="footer-col-title">{{ $strata['footer_col1_title'] }}</h3>
                  <ul class="footer-col-list">
                    <li><a href="{{ route('about') }}" class="footer-link">About {{ $siteName }}</a></li>
                    <li><a href="{{ route('frontend.plans') }}" class="footer-link">Investment Plans</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link">Platform &amp; Services</a></li>
                    <li><a href="{{ route('faq') }}" class="footer-link">Investor FAQs</a></li>
                  </ul>
                </div>

                <div>
                  <h3 class="footer-col-title">{{ $strata['footer_col2_title'] }}</h3>
                  <ul class="footer-col-list">
                    <li><a href="{{ route('security') }}" class="footer-link">Vault Security</a></li>
                    <li><a href="{{ route('licensing') }}" class="footer-link">Licensing &amp; Compliance</a></li>
                    <li><a href="{{ route('terms') }}" class="footer-link">Terms of Service</a></li>
                    <li><a href="{{ route('privacy') }}" class="footer-link">Privacy Policy</a></li>
                  </ul>
                </div>

                <div>
                  <h3 class="footer-col-title">{{ $strata['footer_col3_title'] }}</h3>
                  <ul class="footer-col-list">
                    @auth
                      <li><a href="{{ route('dashboard') }}" class="footer-link">Client Dashboard</a></li>
                      <li><a href="{{ route('mplans') }}" class="footer-link">Active Packages</a></li>
                    @else
                      <li><a href="{{ route('login') }}" class="footer-link">{{ $strata['header_login_text'] }}</a></li>
                      <li><a href="{{ route('register') }}" class="footer-link">Create Account</a></li>
                    @endauth
                    <li><a href="{{ route('markets') }}" class="footer-link">Live Markets</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Contact Support</a></li>
                  </ul>
                </div>
              </nav>
            </div>

            @if(!empty($strata['footer_risk_note']))
              <p style="margin: 26px 0 0; font-size: 12px; line-height: 1.65; color: var(--muted); opacity: 0.78; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px;">
                {{ $strata['footer_risk_note'] }}
              </p>
            @endif
          </div>
        </div>

        <!-- Bottom Accent Strip + Footer Back-to-Top Button -->
        <div class="site-footer-bottom">
          <button type="button" class="footer-top-btn" id="footerBackToTop" data-back-to-top aria-label="Back to top" title="Back to top">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
          </button>

          <div class="lp-container">
            <div class="footer-bottom-inner">
              <div class="footer-copy">{{ $strata['footer_copyright'] }}</div>
              <div class="footer-legal">
                <a href="{{ route('privacy') }}" class="footer-legal-btn">Privacy Policy</a>
                <span class="footer-legal-sep" aria-hidden="true">|</span>
                <a href="{{ route('terms') }}" class="footer-legal-btn">Terms of Service</a>
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!-- Floating Back-to-Top Control (Bottom-Left, Clear of Live Chat Widget) -->
    <button type="button" class="floating-top-btn glass" id="floatingBackToTop" data-back-to-top aria-label="Back to top" title="Back to top">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"></polyline>
      </svg>
    </button>

    <!-- Calm Glass Detail & Live Contact Modal -->
    <div class="modal-backdrop" id="modalBackdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
      <div class="modal-panel" id="modalPanel">
        <div class="modal-header">
          <div>
            <div class="modal-kicker" id="modalKicker">{{ $siteName }}</div>
            <h2 class="modal-title" id="modalTitle">{{ $siteName }}</h2>
          </div>
          <button type="button" class="modal-close" id="modalClose" aria-label="Close dialog">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <ul class="modal-points" id="modalPoints" hidden></ul>
        <form class="modal-form" id="modalForm" novalidate hidden>
          <div id="modalNameGroup" hidden>
            <label class="modal-label" for="modalName">Your name</label>
            <input type="text" id="modalName" class="modal-input" placeholder="Full name" autocomplete="name" />
          </div>
          <div>
            <label class="modal-label" for="modalEmail" id="modalEmailLabel">Your email</label>
            <input type="email" id="modalEmail" class="modal-input" placeholder="name@example.com" autocomplete="email" required />
          </div>
          <div id="modalQuestionGroup" hidden>
            <label class="modal-label" for="modalMessage" id="modalMessageLabel">Your question</label>
            <textarea id="modalMessage" class="modal-textarea" placeholder="Ask about custody, investment plans, payouts, or onboarding..."></textarea>
          </div>
          <div class="modal-error" id="modalError" role="alert"></div>
          <button type="submit" class="modal-submit" id="modalSubmit">Send Message</button>
        </form>
        <div class="modal-success" id="modalSuccess" hidden></div>
      </div>
    </div>

    <script>
      window.STRATA_CONFIG = Object.assign({
        siteName: @json($siteName),
        contactUrl: @json(route('contact.send')),
        csrfToken: @json(csrf_token()),
        modals: {
          'pillar-01': {
            kicker: '01 · Guided Onboarding',
            title: @json($strata['pillar_1_title']),
            body: @json($strata['pillar_1_desc']),
            points: [
              'Streamlined investor onboarding with transparent allocation previews.',
              'Dedicated multi-tier investment vaults suited to every portfolio size.',
              '24/7 live specialist desk with rapid support coverage.'
            ]
          },
          'pillar-02': {
            kicker: '02 · Security Standard',
            title: @json($strata['pillar_2_title']),
            body: @json($strata['pillar_2_desc']),
            points: [
              'Hardware-enforced MPC key sharding with zero single-point custody exposure.',
              'Real-time reserve verification and automated risk safeguards.',
              'Strict 1:1 segregated cold storage architecture.'
            ]
          },
          'pillar-03': {
            kicker: '03 · Asset Coverage',
            title: @json($strata['pillar_3_title']),
            body: @json($strata['pillar_3_desc']),
            points: [
              '1:1 segregated client balances never commingled with corporate treasury.',
              'Independent attestation audits across every settlement corridor.',
              'Withdrawal allowlists and multi-layer vault recovery safeguards.'
            ]
          },
          'step-fund': {
            kicker: 'Step 01 · Funding',
            title: @json($strata['step_1_title']),
            body: @json($strata['step_1_desc']),
            points: [
              'Direct on-chain crypto deposits with rapid confirmations.',
              'Zero hidden deposit conversion spreads.'
            ]
          },
          'step-verify': {
            kicker: 'Step 02 · Identity',
            title: @json($strata['step_2_title']),
            body: @json($strata['step_2_desc']),
            points: [
              'Encrypted verification completed seamlessly from phone or desktop.',
              'Unlocks full withdrawal ceilings and hardware-grade account protection.'
            ]
          },
          'step-trade': {
            kicker: 'Step 03 · Earnings',
            title: @json($strata['step_3_title']),
            body: @json($strata['step_3_desc']),
            points: [
              'Choose from active structured investment tiers inside your dashboard.',
              'Automated payouts credited directly on schedule.'
            ]
          },
          'feature-security': {
            kicker: 'Vault Defense',
            title: @json($strata['feature_1_title']),
            body: @json($strata['feature_1_desc']),
            points: [
              'Multi-signature cold storage protecting deposited capital.',
              'Two-factor authentication and instant account security controls.'
            ]
          },
          'feature-recurring': {
            kicker: 'Automated Yield',
            title: @json($strata['feature_2_title']),
            body: @json($strata['feature_2_desc']),
            points: [
              'Automated scheduled return distributions credited to your balance.',
              'Flexible reinvestment or rapid withdrawals on demand.'
            ]
          },
          'ask-question': {
            kicker: @json($siteName . ' Desk'),
            title: 'Ask a Question',
            body: 'Send your question to our investor support specialists. We reply promptly with clear answers on custody, investment plans, or onboarding.',
            form: true,
            questionField: true,
            emailLabel: 'Your email',
            submitText: 'Send Question',
            successText: 'Question sent. A ' + @json($siteName) + ' specialist will respond to your email shortly.'
          }
        }
      }, window.STRATA_CONFIG || {});
    </script>
    @yield('scripts')
    <script src="{{ asset('themes/strata/assets/js/strata.js') }}?v={{ $strataJsVer }}"></script>
  </body>
</html>
