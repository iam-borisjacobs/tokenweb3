@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $brandInitial = strtoupper(substr(trim($siteName), 0, 1) ?: 'V');
    $hasCustomLogo = !empty($settings->logo) && file_exists(base_path('storage/app/public/' . $settings->logo));
    $lightLogoUrl = $hasCustomLogo ? asset('storage/app/public/' . $settings->logo) : null;
    $hasCustomDarkLogo = !empty($settings->dark_logo) && file_exists(base_path('storage/app/public/' . $settings->dark_logo));
    $darkLogoUrl = $hasCustomDarkLogo ? asset('storage/app/public/' . $settings->dark_logo) : $lightLogoUrl;
    $isHome = !empty($isHomeHeader);
    $plansHref = $isHome ? '#investment-plans' : route('home') . '#investment-plans';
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
    <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_platform_label'] }}</a>
    <a href="{{ $plansHref }}" class="nav-link" @if($isHome) data-anim="header" @endif>{{ $strata['nav_plans_label'] }}</a>
    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_about_label'] }}</a>
    <a href="{{ route('faq') }}" class="nav-link {{ request()->routeIs('faq') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_faq_label'] }}</a>
    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" @if($isHome) data-anim="header" @endif>{{ $strata['nav_contact_label'] }}</a>
</nav>

<div class="header-actions">
    <button
        type="button"
        class="theme-toggle glass"
        data-theme-toggle
        @if($isHome) data-anim="header" @endif
        aria-label="Switch to light view"
        aria-pressed="false"
        title="Toggle light or dark view"
    >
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

    @auth
        <a href="{{ route('dashboard') }}" class="header-cta glass" @if($isHome) data-anim="header" @endif>Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="login-btn" @if($isHome) data-anim="header" @endif>{{ $strata['header_login_text'] }}</a>
        <a href="{{ route('register') }}" class="header-cta glass" @if($isHome) data-anim="header" @endif>{{ $strata['header_cta_text'] }}</a>
    @endauth
</div>

<div class="mobile-controls">
    <button
        type="button"
        class="theme-toggle glass"
        data-theme-toggle
        @if($isHome) data-anim="header" @endif
        aria-label="Switch to light view"
        aria-pressed="false"
        title="Toggle light or dark view"
    >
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
    <a href="{{ route('home') }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_home_label'] }}</a>
    <a href="{{ route('services') }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_platform_label'] }}</a>
    <a href="{{ $plansHref }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_plans_label'] }}</a>
    <a href="{{ route('about') }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_about_label'] }}</a>
    <a href="{{ route('faq') }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_faq_label'] }}</a>
    <a href="{{ route('contact') }}" class="mobile-nav-link" role="menuitem">{{ $strata['nav_contact_label'] }}</a>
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
