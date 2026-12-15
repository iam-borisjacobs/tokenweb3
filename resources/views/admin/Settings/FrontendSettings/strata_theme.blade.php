@php
    $strataData = isset($strata) && is_array($strata)
        ? $strata
        : ($settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($settings->site_name ?? null));
    $isStrataActive = strtolower($settings->frontend_template ?? 'default') === 'strata';
@endphp

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
            <h5 class="f-w-700 mb-0">Strata Theme — Write-Ups, Sections &amp; Footer Manager</h5>
            @if($isStrataActive)
                <span class="badge bg-success rounded-pill px-3 py-1 f-11"><i class="fa fa-check-circle me-1"></i> Active Frontend Theme</span>
            @else
                <span class="badge bg-secondary bg-opacity-25 text-muted rounded-pill px-3 py-1 f-11">Inactive — Activate in Theme &amp; Display</span>
            @endif
        </div>
        <small class="text-muted">
            Customize all headlines, paragraphs, stat highlights, button labels, and footer details for the Strata Web3 theme.
            You can use <code>{site_name}</code> and <code>{year}</code> anywhere for automatic brand updates.
        </small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('appsettingshow') }}#info" class="btn btn-outline-secondary btn-sm rounded-pill px-3 f-12">
            <i class="fa fa-globe me-1"></i> Site Name &amp; Logos
        </a>
        <a href="{{ route('plans') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 f-12">
            <i class="fa fa-layer-group me-1"></i> Manage Plans
        </a>
        <a href="{{ route('appsettingshow') }}#display" class="btn btn-outline-primary btn-sm rounded-pill px-3 f-12">
            <i class="fa fa-paint-brush me-1"></i> Switch Theme
        </a>
    </div>
</div>

<form action="{{ route('savestratacontent') }}" method="POST" id="strataContentForm">
    @csrf

    <div class="row g-4">
        <!-- 1. Header & Navigation -->
        <div class="col-12">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-bars me-2"></i>1. Header &amp; Navigation</h6>
                <small class="text-muted d-block mb-3">Site name and logos are synced automatically from <strong>App Settings → Website Information</strong>. Edit nav labels and CTA buttons below.</small>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Optional Brand Superscript Badge</label>
                        <input type="text" name="strata[brand_badge_text]" value="{{ $strataData['brand_badge_text'] ?? '' }}" class="form-control" placeholder="Leave empty or e.g. PRO, WEB3">
                        <small class="text-muted f-11">Shown next to wordmark when no custom logo image is uploaded.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Login Button Text</label>
                        <input type="text" name="strata[header_login_text]" value="{{ $strataData['header_login_text'] ?? 'Log in' }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Header Primary CTA Text</label>
                        <input type="text" name="strata[header_cta_text]" value="{{ $strataData['header_cta_text'] ?? 'Get Started' }}" class="form-control" required>
                    </div>

                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 1 (Home)</label>
                        <input type="text" name="strata[nav_home_label]" value="{{ $strataData['nav_home_label'] ?? 'Home' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 2 (Services)</label>
                        <input type="text" name="strata[nav_platform_label]" value="{{ $strataData['nav_platform_label'] ?? 'Platform' }}" class="form-control form-control-sm mb-1">
                        <select name="strata[nav_show_platform]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['nav_show_platform'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                            <option value="no" {{ ($strataData['nav_show_platform'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 3 (Plans)</label>
                        <input type="text" name="strata[nav_plans_label]" value="{{ $strataData['nav_plans_label'] ?? 'Plans' }}" class="form-control form-control-sm mb-1">
                        <select name="strata[nav_show_plans]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['nav_show_plans'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                            <option value="no" {{ ($strataData['nav_show_plans'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 4 (About)</label>
                        <input type="text" name="strata[nav_about_label]" value="{{ $strataData['nav_about_label'] ?? 'About' }}" class="form-control form-control-sm mb-1">
                        <select name="strata[nav_show_about]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['nav_show_about'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                            <option value="no" {{ ($strataData['nav_show_about'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 5 (FAQs)</label>
                        <input type="text" name="strata[nav_faq_label]" value="{{ $strataData['nav_faq_label'] ?? 'FAQs' }}" class="form-control form-control-sm mb-1">
                        <select name="strata[nav_show_faq]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['nav_show_faq'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                            <option value="no" {{ ($strataData['nav_show_faq'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <label class="form-label f-w-600 f-12">Nav 6 (Contact)</label>
                        <input type="text" name="strata[nav_contact_label]" value="{{ $strataData['nav_contact_label'] ?? 'Contact' }}" class="form-control form-control-sm mb-1">
                        <select name="strata[nav_show_contact]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['nav_show_contact'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                            <option value="no" {{ ($strataData['nav_show_contact'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>

                    <div class="col-12 pt-2 border-top">
                        <label class="form-label f-w-700 f-12 text-uppercase text-muted mb-2 d-block">Header "More ▾" Dropdown Menu Pages</label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label f-w-600 f-12">Dropdown Button Label</label>
                                <input type="text" name="strata[nav_more_label]" value="{{ $strataData['nav_more_label'] ?? 'More' }}" class="form-control form-control-sm" placeholder="More">
                                <small class="text-muted f-11">Automatically hides if all dropdown pages below are hidden.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label f-w-600 f-12">Live Markets Page (/markets)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="strata[nav_markets_label]" value="{{ $strataData['nav_markets_label'] ?? 'Live Markets' }}" class="form-control" placeholder="Live Markets">
                                    <select name="strata[nav_show_markets]" class="form-select" style="max-width: 92px;">
                                        <option value="yes" {{ ($strataData['nav_show_markets'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                                        <option value="no" {{ ($strataData['nav_show_markets'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label f-w-600 f-12">Licensing &amp; Compliance (/licensing)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="strata[nav_licensing_label]" value="{{ $strataData['nav_licensing_label'] ?? 'Licensing & Compliance' }}" class="form-control" placeholder="Licensing & Compliance">
                                    <select name="strata[nav_show_licensing]" class="form-select" style="max-width: 92px;">
                                        <option value="yes" {{ ($strataData['nav_show_licensing'] ?? 'yes') !== 'no' ? 'selected' : '' }}>Show</option>
                                        <option value="no" {{ ($strataData['nav_show_licensing'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Hero Section -->
        <div class="col-12">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-star me-2"></i>2. Hero Banner, Write-Up &amp; Key Metrics</h6>
                <small class="text-muted d-block mb-3">Controls the main above-the-fold headline, subheadline, buttons, key stats, ticker bar, and partner ribbon.</small>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Headline Line 1</label>
                        <input type="text" name="strata[hero_line_1]" value="{{ $strataData['hero_line_1'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Headline Line 2</label>
                        <input type="text" name="strata[hero_line_2]" value="{{ $strataData['hero_line_2'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-13">Headline Line 3</label>
                        <input type="text" name="strata[hero_line_3]" value="{{ $strataData['hero_line_3'] ?? '' }}" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label f-w-600 f-13">Hero Subheadline Write-Up</label>
                        <textarea name="strata[hero_subline]" rows="2" class="form-control">{{ $strataData['hero_subline'] ?? '' }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-13">Primary Button Text</label>
                        <input type="text" name="strata[hero_primary_cta]" value="{{ $strataData['hero_primary_cta'] ?? 'Get Started' }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-13">Secondary Button Text</label>
                        <input type="text" name="strata[hero_secondary_cta]" value="{{ $strataData['hero_secondary_cta'] ?? 'Explore Plans' }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-13">Live Market Ticker Bar</label>
                        <select name="strata[show_ticker]" class="form-select">
                            <option value="yes" {{ ($strataData['show_ticker'] ?? 'yes') === 'yes' ? 'selected' : '' }}>Show Ticker</option>
                            <option value="no" {{ ($strataData['show_ticker'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide Ticker</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-13">Partners Ribbon Strip</label>
                        <select name="strata[show_partners]" class="form-select">
                            <option value="yes" {{ ($strataData['show_partners'] ?? 'yes') === 'yes' ? 'selected' : '' }}>Show Ribbon</option>
                            <option value="no" {{ ($strataData['show_partners'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide Ribbon</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-white bg-opacity-50">
                            <label class="form-label f-w-600 f-12 mb-1">Hero Metric 1 (Value / Label)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="strata[stat_1_value]" value="{{ $strataData['stat_1_value'] ?? '$18M+' }}" class="form-control" placeholder="$18M+">
                                <input type="text" name="strata[stat_1_label]" value="{{ $strataData['stat_1_label'] ?? 'managed' }}" class="form-control" placeholder="managed">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-white bg-opacity-50">
                            <label class="form-label f-w-600 f-12 mb-1">Hero Metric 2 (Value / Label)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="strata[stat_2_value]" value="{{ $strataData['stat_2_value'] ?? '24/7' }}" class="form-control" placeholder="24/7">
                                <input type="text" name="strata[stat_2_label]" value="{{ $strataData['stat_2_label'] ?? 'payouts' }}" class="form-control" placeholder="payouts">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-white bg-opacity-50">
                            <label class="form-label f-w-600 f-12 mb-1">Hero Metric 3 (Value / Label)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="strata[stat_3_value]" value="{{ $strataData['stat_3_value'] ?? '99.9%' }}" class="form-control" placeholder="99.9%">
                                <input type="text" name="strata[stat_3_label]" value="{{ $strataData['stat_3_label'] ?? 'uptime' }}" class="form-control" placeholder="uptime">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Section 1: Core Trust Pillars -->
        <div class="col-12">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-shield-alt me-2"></i>3. Core Trust Pillars Section</h6>
                <small class="text-muted d-block mb-3">Section heading, intro write-up, and the 3 interactive trust pillar cards.</small>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Heading Prefix</label>
                        <input type="text" name="strata[pillars_heading_prefix]" value="{{ $strataData['pillars_heading_prefix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Highlighted Accent Word</label>
                        <input type="text" name="strata[pillars_heading_accent]" value="{{ $strataData['pillars_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label f-w-600 f-12">Heading Suffix</label>
                        <input type="text" name="strata[pillars_heading_suffix]" value="{{ $strataData['pillars_heading_suffix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label f-w-600 f-12">Section Intro Copy</label>
                        <textarea name="strata[pillars_intro]" rows="2" class="form-control form-control-sm">{{ $strataData['pillars_intro'] ?? '' }}</textarea>
                    </div>

                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-primary mb-2 f-11">Pillar 01</span>
                            <input type="text" name="strata[pillar_1_title]" value="{{ $strataData['pillar_1_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600" placeholder="Pillar 1 Title">
                            <textarea name="strata[pillar_1_desc]" rows="3" class="form-control form-control-sm" placeholder="Pillar 1 Description">{{ $strataData['pillar_1_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-primary mb-2 f-11">Pillar 02 (Featured)</span>
                            <input type="text" name="strata[pillar_2_title]" value="{{ $strataData['pillar_2_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600" placeholder="Pillar 2 Title">
                            <textarea name="strata[pillar_2_desc]" rows="3" class="form-control form-control-sm" placeholder="Pillar 2 Description">{{ $strataData['pillar_2_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-primary mb-2 f-11">Pillar 03</span>
                            <input type="text" name="strata[pillar_3_title]" value="{{ $strataData['pillar_3_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600" placeholder="Pillar 3 Title">
                            <textarea name="strata[pillar_3_desc]" rows="3" class="form-control form-control-sm" placeholder="Pillar 3 Description">{{ $strataData['pillar_3_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Section 2: Trusted Platform & Section 3: Portfolio Steps -->
        <div class="col-lg-6">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25 h-100">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-chart-area me-2"></i>4. Trusted Platform Section</h6>
                <small class="text-muted d-block mb-3">Narrative next to the interactive BTC / ETH / USDT market curve.</small>

                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Prefix</label>
                        <input type="text" name="strata[platform_heading_muted_1]" value="{{ $strataData['platform_heading_muted_1'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Accent Word</label>
                        <input type="text" name="strata[platform_heading_accent]" value="{{ $strataData['platform_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Line 2</label>
                        <input type="text" name="strata[platform_heading_rest]" value="{{ $strataData['platform_heading_rest'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label f-w-600 f-12">Paragraph 1</label>
                    <textarea name="strata[platform_para_1]" rows="3" class="form-control form-control-sm">{{ $strataData['platform_para_1'] ?? '' }}</textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label f-w-600 f-12">Paragraph 2</label>
                    <textarea name="strata[platform_para_2]" rows="3" class="form-control form-control-sm">{{ $strataData['platform_para_2'] ?? '' }}</textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Primary CTA Label</label>
                        <input type="text" name="strata[platform_primary_cta]" value="{{ $strataData['platform_primary_cta'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Secondary Link Label</label>
                        <input type="text" name="strata[platform_secondary_cta]" value="{{ $strataData['platform_secondary_cta'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25 h-100">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-mobile-alt me-2"></i>5. Mobile &amp; Features Showcase</h6>
                <small class="text-muted d-block mb-3">Feature highlights next to the dual-smartphone showcase.</small>

                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Prefix</label>
                        <input type="text" name="strata[mobile_heading_prefix]" value="{{ $strataData['mobile_heading_prefix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Accent Word</label>
                        <input type="text" name="strata[mobile_heading_accent]" value="{{ $strataData['mobile_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label f-w-600 f-12">Suffix</label>
                        <input type="text" name="strata[mobile_heading_suffix]" value="{{ $strataData['mobile_heading_suffix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label f-w-600 f-12">Section Intro</label>
                    <textarea name="strata[mobile_intro]" rows="2" class="form-control form-control-sm">{{ $strataData['mobile_intro'] ?? '' }}</textarea>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Feature 1 Title</label>
                        <input type="text" name="strata[feature_1_title]" value="{{ $strataData['feature_1_title'] ?? '' }}" class="form-control form-control-sm mb-1">
                        <textarea name="strata[feature_1_desc]" rows="2" class="form-control form-control-sm">{{ $strataData['feature_1_desc'] ?? '' }}</textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Feature 2 Title</label>
                        <input type="text" name="strata[feature_2_title]" value="{{ $strataData['feature_2_title'] ?? '' }}" class="form-control form-control-sm mb-1">
                        <textarea name="strata[feature_2_desc]" rows="2" class="form-control form-control-sm">{{ $strataData['feature_2_desc'] ?? '' }}</textarea>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Phone Screen Title</label>
                        <input type="text" name="strata[phone_title]" value="{{ $strataData['phone_title'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Phone Screen Subtitle</label>
                        <input type="text" name="strata[phone_subtitle]" value="{{ $strataData['phone_subtitle'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Portfolio 3 Steps -->
        <div class="col-12">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-shoe-prints me-2"></i>6. Build Your Crypto Portfolio (3 Onboarding Steps)</h6>
                <small class="text-muted d-block mb-3">Heading, description, and the 3 investor onboarding steps.</small>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Heading Prefix</label>
                        <input type="text" name="strata[portfolio_heading_prefix]" value="{{ $strataData['portfolio_heading_prefix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Accent Word</label>
                        <input type="text" name="strata[portfolio_heading_accent]" value="{{ $strataData['portfolio_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label f-w-600 f-12">Heading Suffix</label>
                        <input type="text" name="strata[portfolio_heading_suffix]" value="{{ $strataData['portfolio_heading_suffix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label f-w-600 f-12">Intro Write-Up</label>
                        <textarea name="strata[portfolio_intro]" rows="2" class="form-control form-control-sm">{{ $strataData['portfolio_intro'] ?? '' }}</textarea>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-info text-white mb-2 f-11">Step 1</span>
                            <input type="text" name="strata[step_1_title]" value="{{ $strataData['step_1_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600">
                            <textarea name="strata[step_1_desc]" rows="2" class="form-control form-control-sm">{{ $strataData['step_1_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-info text-white mb-2 f-11">Step 2 (Featured)</span>
                            <input type="text" name="strata[step_2_title]" value="{{ $strataData['step_2_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600">
                            <textarea name="strata[step_2_desc]" rows="2" class="form-control form-control-sm">{{ $strataData['step_2_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-info text-white mb-2 f-11">Step 3</span>
                            <input type="text" name="strata[step_3_title]" value="{{ $strataData['step_3_title'] ?? '' }}" class="form-control form-control-sm mb-2 f-w-600">
                            <textarea name="strata[step_3_desc]" rows="2" class="form-control form-control-sm">{{ $strataData['step_3_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Plans & FAQs Section Headers -->
        <div class="col-lg-6">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25 h-100">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-layer-group me-2"></i>7. Investment Plans Section Header</h6>
                <small class="text-muted d-block mb-3">Individual plans, ROI %, durations &amp; capital limits pull live from <a href="{{ route('plans') }}" class="text-primary f-w-600">Admin → Investment Plans</a>.</small>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Heading Prefix</label>
                        <input type="text" name="strata[plans_heading_prefix]" value="{{ $strataData['plans_heading_prefix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Accent Word</label>
                        <input type="text" name="strata[plans_heading_accent]" value="{{ $strataData['plans_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label f-w-600 f-12">Plans Intro Write-Up</label>
                    <textarea name="strata[plans_intro]" rows="2" class="form-control form-control-sm">{{ $strataData['plans_intro'] ?? '' }}</textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Spotlight Badge</label>
                        <input type="text" name="strata[plans_spotlight_kicker]" value="{{ $strataData['plans_spotlight_kicker'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Spotlight Headline</label>
                        <input type="text" name="strata[plans_spotlight_title]" value="{{ $strataData['plans_spotlight_title'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25 h-100">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-question-circle me-2"></i>8. Investor FAQs Section Header</h6>
                <small class="text-muted d-block mb-3">Individual questions and answers sync live from the <strong>FAQs tab</strong> on this page.</small>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Heading Prefix</label>
                        <input type="text" name="strata[faq_heading_prefix]" value="{{ $strataData['faq_heading_prefix'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Accent Word</label>
                        <input type="text" name="strata[faq_heading_accent]" value="{{ $strataData['faq_heading_accent'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label f-w-600 f-12">FAQ Intro Write-Up</label>
                    <textarea name="strata[faq_intro]" rows="2" class="form-control form-control-sm">{{ $strataData['faq_intro'] ?? '' }}</textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Bottom Help Prompt</label>
                        <input type="text" name="strata[faq_cta_prompt]" value="{{ $strataData['faq_cta_prompt'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label f-w-600 f-12">Help Link Label</label>
                        <input type="text" name="strata[faq_cta_link_text]" value="{{ $strataData['faq_cta_link_text'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- 9. Footer Write-Up, Columns, Newsletter & Social Links -->
        <div class="col-12">
            <div class="p-4 border rounded-3 bg-light bg-opacity-25" style="border-left: 4px solid #6f5adc !important;">
                <h6 class="f-w-700 mb-1 text-primary"><i class="fa fa-window-maximize me-2"></i>9. Footer Write-Up, Contact Info &amp; Social Links</h6>
                <small class="text-muted d-block mb-3">Control footer narrative, column headings, newsletter bar, copyright line, risk notice, and social links. Leave any social URL blank to hide it.</small>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label f-w-600 f-13">Footer Brand Description / Tagline</label>
                        <textarea name="strata[footer_description]" rows="2" class="form-control">{{ $strataData['footer_description'] ?? '' }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-12">Column 1 Heading</label>
                        <input type="text" name="strata[footer_col1_title]" value="{{ $strataData['footer_col1_title'] ?? 'Company' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-12">Column 2 Heading</label>
                        <input type="text" name="strata[footer_col2_title]" value="{{ $strataData['footer_col2_title'] ?? 'Security' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label f-w-600 f-12">Column 3 Heading</label>
                        <input type="text" name="strata[footer_col3_title]" value="{{ $strataData['footer_col3_title'] ?? 'Resources' }}" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Newsletter Form</label>
                        <select name="strata[footer_newsletter_enabled]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['footer_newsletter_enabled'] ?? 'yes') === 'yes' ? 'selected' : '' }}>Show Newsletter</option>
                            <option value="no" {{ ($strataData['footer_newsletter_enabled'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide Newsletter</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Newsletter Input Placeholder</label>
                        <input type="text" name="strata[footer_newsletter_placeholder]" value="{{ $strataData['footer_newsletter_placeholder'] ?? 'Enter your email' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Newsletter Button Text</label>
                        <input type="text" name="strata[footer_newsletter_btn]" value="{{ $strataData['footer_newsletter_btn'] ?? 'Subscribe' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label f-w-600 f-12">Show Contact Details</label>
                        <select name="strata[footer_show_contact]" class="form-select form-select-sm">
                            <option value="yes" {{ ($strataData['footer_show_contact'] ?? 'yes') === 'yes' ? 'selected' : '' }}>Show Email / Phone / Office</option>
                            <option value="no" {{ ($strataData['footer_show_contact'] ?? 'yes') === 'no' ? 'selected' : '' }}>Hide Contact Details</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label f-w-600 f-13">Footer Copyright Line</label>
                        <input type="text" name="strata[footer_copyright]" value="{{ $strataData['footer_copyright'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label f-w-600 f-13">Footer Risk / Compliance Note (Optional)</label>
                        <input type="text" name="strata[footer_risk_note]" value="{{ $strataData['footer_risk_note'] ?? '' }}" class="form-control" placeholder="Leave empty to hide">
                    </div>

                    <div class="col-12 pt-2 border-top">
                        <label class="form-label f-w-700 f-12 text-uppercase text-muted mb-2 d-block">Footer Social Links (Optional — leave blank to hide)</label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="url" name="strata[social_facebook]" value="{{ $strataData['social_facebook'] ?? '' }}" class="form-control form-control-sm" placeholder="Facebook URL (https://...)">
                            </div>
                            <div class="col-md-4">
                                <input type="url" name="strata[social_linkedin]" value="{{ $strataData['social_linkedin'] ?? '' }}" class="form-control form-control-sm" placeholder="LinkedIn URL (https://...)">
                            </div>
                            <div class="col-md-4">
                                <input type="url" name="strata[social_instagram]" value="{{ $strataData['social_instagram'] ?? '' }}" class="form-control form-control-sm" placeholder="Instagram URL (https://...)">
                            </div>
                            <div class="col-md-4">
                                <input type="url" name="strata[social_twitter]" value="{{ $strataData['social_twitter'] ?? '' }}" class="form-control form-control-sm" placeholder="X / Twitter URL (https://...)">
                            </div>
                            <div class="col-md-4">
                                <input type="url" name="strata[social_telegram]" value="{{ $strataData['social_telegram'] ?? '' }}" class="form-control form-control-sm" placeholder="Telegram URL (auto-uses Preferences if blank)">
                            </div>
                            <div class="col-md-4">
                                <input type="url" name="strata[social_whatsapp]" value="{{ $strataData['social_whatsapp'] ?? '' }}" class="form-control form-control-sm" placeholder="WhatsApp URL (auto-uses Preferences if blank)">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Controls -->
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2">
            <button type="button" class="btn btn-outline-danger rounded-pill px-4 f-13" onclick="if(confirm('Reset all Strata theme write-ups and footer text back to dynamic brand defaults?')) { document.getElementById('resetStrataForm').submit(); }">
                <i class="fa fa-undo me-1"></i> Reset to Defaults
            </button>
            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 f-w-600 shadow-sm">
                <i class="fa fa-save me-1"></i> Save Strata Theme Content &amp; Footer
            </button>
        </div>
    </div>
</form>

<form id="resetStrataForm" action="{{ route('resetstratacontent') }}" method="POST" class="d-none">
    @csrf
</form>
