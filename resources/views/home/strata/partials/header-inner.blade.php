@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $brandInitial = strtoupper(substr(trim($siteName), 0, 1) ?: 'V');
    $hasCustomLogo = !empty($settings->logo) && file_exists(base_path('storage/app/public/' . $settings->logo));
    $lightLogoUrl = $hasCustomLogo ? asset('storage/app/public/' . $settings->logo) : null;
    $hasCustomDarkLogo = !empty($settings->dark_logo) && file_exists(base_path('storage/app/public/' . $settings->dark_logo));
    $darkLogoUrl = $hasCustomDarkLogo ? asset('storage/app/public/' . $settings->dark_logo) : $lightLogoUrl;
    $isHome = !empty($isHomeHeader);
    $showPlatform = ($strata['nav_show_platform'] ?? 'yes') !== 'no';
    $showPlans = ($strata['nav_show_plans'] ?? 'yes') !== 'no';
    $showAbout = ($strata['nav_show_about'] ?? 'yes') !== 'no';
    $showFaq = ($strata['nav_show_faq'] ?? 'yes') !== 'no';
    $showContact = ($strata['nav_show_contact'] ?? 'yes') !== 'no';
    $showMarkets = ($strata['nav_show_markets'] ?? 'yes') !== 'no';
    $showLicensing = ($strata['nav_show_licensing'] ?? 'yes') !== 'no';
    $hasMoreMenu = $showMarkets || $showLicensing;
    $isMoreActive = request()->routeIs('markets') || request()->routeIs('licensing');
@endphp

<a href="{{ route('home') }}" class="brand" @if($isHome) data-anim="header" @endif aria-label="{{ $siteName }} home">
    @if($lightLogoUrl)
        <img class="strata-logo-img strata-logo-light" src="{{ $lightLogoUrl }}" alt="{{ $siteName }}">
        <img class="strata-logo-img strata-logo-dark" src="{{ $darkLogoUrl }}" alt="{{ $siteName }}" @if(!$hasCustomDarkLogo) style="filter: brightness(0.18);" @endif>
    @else
        <span class="brand-tile" aria-hidden="true">
            <span class="brand-s">{{ $brandInitial }}</span>
        </span>
        <span class="brand-wordmark">
            {{ $siteName }}@if(!empty($strata['brand_badge_text']))<sup class="brand-ai">{{ $strata['brand_badge_text'] }}</sup>@endif
        </span>
    @endif
</a>

<nav class="header-nav" aria-label="Primary navigation">
    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_home_label'] }}</a>
    @if($showPlatform)
        <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_platform_label'] }}</a>
    @endif
    @if($showPlans)
        <a href="{{ route('frontend.plans') }}" class="nav-link {{ request()->routeIs('frontend.plans') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_plans_label'] }}</a>
    @endif
    @if($showAbout)
        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_about_label'] }}</a>
    @endif
    @if($showFaq)
        <a href="{{ route('faq') }}" class="nav-link {{ request()->routeIs('faq') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_faq_label'] }}</a>
    @endif
    @if($showContact)
        <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_contact_label'] }}</a>
    @endif

    @if($hasMoreMenu)
        <div class="nav-dropdown" data-nav-dropdown @if($isHome) data-anim="header" @endif>
            <button
                type="button"
                class="nav-link nav-dropdown-trigger {{ $isMoreActive ? 'is-active' : '' }}"
                data-nav-dropdown-trigger
                aria-expanded="false"
                aria-haspopup="true"
            >
                <span>{{ $strata['nav_more_label'] ?? 'More' }}</span>
                <svg class="nav-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>

            <div class="nav-dropdown-menu" data-nav-dropdown-menu role="menu" aria-label="Additional pages">
                @if($showMarkets)
                    <a href="{{ route('markets') }}" class="nav-dropdown-item {{ request()->routeIs('markets') ? 'is-active' : '' }}" role="menuitem">
                        <span class="nav-dropdown-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        </span>
                        <span class="nav-dropdown-text">
                            <span class="nav-dropdown-title">{{ $strata['nav_markets_label'] ?? 'Live Markets' }}</span>
                            <span class="nav-dropdown-sub">Real-time charts &amp; spot pricing</span>
                        </span>
                    </a>
                @endif
                @if($showLicensing)
                    <a href="{{ route('licensing') }}" class="nav-dropdown-item {{ request()->routeIs('licensing') ? 'is-active' : '' }}" role="menuitem">
                        <span class="nav-dropdown-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
                        </span>
                        <span class="nav-dropdown-text">
                            <span class="nav-dropdown-title">{{ $strata['nav_licensing_label'] ?? 'Licensing & Compliance' }}</span>
                            <span class="nav-dropdown-sub">KYC/AML, audits &amp; custody standards</span>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    @endif
</nav>

<div class="header-actions">
    <div class="theme-switcher" data-theme-switcher>
        <button
            type="button"
            class="theme-toggle glass"
            data-theme-menu-trigger
            @if($isHome) data-anim="header" @endif
            aria-haspopup="menu"
            aria-expanded="false"
            aria-label="Theme appearance"
            title="Appearance: System"
        >
            <svg class="theme-icon theme-icon-system" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="3.5" width="19" height="13" rx="2"></rect>
                <line x1="8" y1="20.5" x2="16" y2="20.5"></line>
                <line x1="12" y1="16.5" x2="12" y2="20.5"></line>
            </svg>
            <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4.2"></circle>
                <line x1="12" y1="2.5" x2="12" y2="5"></line>
                <line x1="12" y1="19" x2="12" y2="21.5"></line>
                <line x1="4.93" y1="4.93" x2="6.7" y2="6.7"></line>
                <line x1="17.3" y1="17.3" x2="19.07" y2="19.07"></line>
                <line x1="2.5" y1="12" x2="5" y2="12"></line>
                <line x1="19" y1="12" x2="21.5" y2="12"></line>
                <line x1="4.93" y1="19.07" x2="6.7" y2="17.3"></line>
                <line x1="17.3" y1="6.7" x2="19.07" y2="4.93"></line>
            </svg>
            <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z"></path>
            </svg>
        </button>
        <div class="theme-menu" role="menu" aria-label="Appearance theme">
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="true" data-theme-choice="system">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="3.5" width="19" height="13" rx="2"></rect>
                        <line x1="8" y1="20.5" x2="16" y2="20.5"></line>
                        <line x1="12" y1="16.5" x2="12" y2="20.5"></line>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">System</span>
                    <span class="theme-option-sub" data-system-theme-hint>Auto</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="false" data-theme-choice="light">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4.2"></circle>
                        <line x1="12" y1="2.5" x2="12" y2="5"></line>
                        <line x1="12" y1="19" x2="12" y2="21.5"></line>
                        <line x1="4.93" y1="4.93" x2="6.7" y2="6.7"></line>
                        <line x1="17.3" y1="17.3" x2="19.07" y2="19.07"></line>
                        <line x1="2.5" y1="12" x2="5" y2="12"></line>
                        <line x1="19" y1="12" x2="21.5" y2="12"></line>
                        <line x1="4.93" y1="19.07" x2="6.7" y2="17.3"></line>
                        <line x1="17.3" y1="6.7" x2="19.07" y2="4.93"></line>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">Light</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="false" data-theme-choice="dark">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z"></path>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">Dark</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
        </div>
    </div>

    @auth
        <a href="{{ route('dashboard') }}" class="header-cta glass" @if($isHome) data-anim="header" @endif>Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="login-btn" @if($isHome) data-anim="header" @endif>{{ $strata['header_login_text'] }}</a>
        <a href="{{ route('register') }}" class="header-cta glass" @if($isHome) data-anim="header" @endif>{{ $strata['header_cta_text'] }}</a>
    @endauth
</div>

<div class="mobile-controls">
    <div class="theme-switcher" data-theme-switcher>
        <button
            type="button"
            class="theme-toggle glass"
            data-theme-menu-trigger
            @if($isHome) data-anim="header" @endif
            aria-haspopup="menu"
            aria-expanded="false"
            aria-label="Theme appearance"
            title="Appearance: System"
        >
            <svg class="theme-icon theme-icon-system" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="3.5" width="19" height="13" rx="2"></rect>
                <line x1="8" y1="20.5" x2="16" y2="20.5"></line>
                <line x1="12" y1="16.5" x2="12" y2="20.5"></line>
            </svg>
            <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4.2"></circle>
                <line x1="12" y1="2.5" x2="12" y2="5"></line>
                <line x1="12" y1="19" x2="12" y2="21.5"></line>
                <line x1="4.93" y1="4.93" x2="6.7" y2="6.7"></line>
                <line x1="17.3" y1="17.3" x2="19.07" y2="19.07"></line>
                <line x1="2.5" y1="12" x2="5" y2="12"></line>
                <line x1="19" y1="12" x2="21.5" y2="12"></line>
                <line x1="4.93" y1="19.07" x2="6.7" y2="17.3"></line>
                <line x1="17.3" y1="6.7" x2="19.07" y2="4.93"></line>
            </svg>
            <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z"></path>
            </svg>
        </button>
        <div class="theme-menu" role="menu" aria-label="Appearance theme">
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="true" data-theme-choice="system">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="3.5" width="19" height="13" rx="2"></rect>
                        <line x1="8" y1="20.5" x2="16" y2="20.5"></line>
                        <line x1="12" y1="16.5" x2="12" y2="20.5"></line>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">System</span>
                    <span class="theme-option-sub" data-system-theme-hint>Auto</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="false" data-theme-choice="light">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4.2"></circle>
                        <line x1="12" y1="2.5" x2="12" y2="5"></line>
                        <line x1="12" y1="19" x2="12" y2="21.5"></line>
                        <line x1="4.93" y1="4.93" x2="6.7" y2="6.7"></line>
                        <line x1="17.3" y1="17.3" x2="19.07" y2="19.07"></line>
                        <line x1="2.5" y1="12" x2="5" y2="12"></line>
                        <line x1="19" y1="12" x2="21.5" y2="12"></line>
                        <line x1="4.93" y1="19.07" x2="6.7" y2="17.3"></line>
                        <line x1="17.3" y1="6.7" x2="19.07" y2="4.93"></line>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">Light</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
            <button type="button" class="theme-option" role="menuitemradio" aria-checked="false" data-theme-choice="dark">
                <span class="theme-option-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z"></path>
                    </svg>
                </span>
                <span class="theme-option-text">
                    <span class="theme-option-label">Dark</span>
                </span>
                <svg class="theme-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
        </div>
    </div>
    <button
        type="button"
        class="menu-toggle glass"
        id="menuToggle"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="mobileDropdown"
        @if($isHome) data-anim="header" @endif
    >
        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <line x1="4" y1="8" x2="20" y2="8"></line>
            <line x1="4" y1="16" x2="20" y2="16"></line>
        </svg>
    </button>
</div>

<div class="mobile-dropdown" id="mobileDropdown" role="menu" aria-label="Mobile navigation">
    <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_home_label'] }}</a>
    @if($showPlatform)
        <a href="{{ route('services') }}" class="mobile-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_platform_label'] }}</a>
    @endif
    @if($showPlans)
        <a href="{{ route('frontend.plans') }}" class="mobile-nav-link {{ request()->routeIs('frontend.plans') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_plans_label'] }}</a>
    @endif
    @if($showAbout)
        <a href="{{ route('about') }}" class="mobile-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_about_label'] }}</a>
    @endif
    @if($showFaq)
        <a href="{{ route('faq') }}" class="mobile-nav-link {{ request()->routeIs('faq') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_faq_label'] }}</a>
    @endif
    @if($showContact)
        <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_contact_label'] }}</a>
    @endif

    @if($hasMoreMenu)
        <div class="mobile-dropdown-divider" aria-hidden="true"></div>
        <div class="mobile-nav-section-label">{{ $strata['nav_more_label'] ?? 'More' }}</div>
        @if($showMarkets)
            <a href="{{ route('markets') }}" class="mobile-nav-link {{ request()->routeIs('markets') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_markets_label'] ?? 'Live Markets' }}</a>
        @endif
        @if($showLicensing)
            <a href="{{ route('licensing') }}" class="mobile-nav-link {{ request()->routeIs('licensing') ? 'is-active' : '' }}" role="menuitem">{{ $strata['nav_licensing_label'] ?? 'Licensing & Compliance' }}</a>
        @endif
    @endif

    <div class="mobile-dropdown-divider" aria-hidden="true"></div>
    <div class="mobile-dropdown-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="mobile-cta-btn glass" role="menuitem" style="width:100%;">Go to Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="mobile-login-btn" role="menuitem">{{ $strata['header_login_text'] }}</a>
            <a href="{{ route('register') }}" class="mobile-cta-btn glass" role="menuitem">{{ $strata['header_cta_text'] }}</a>
        @endauth
    </div>
</div>
