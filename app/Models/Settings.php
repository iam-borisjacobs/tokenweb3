<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'return_capital' => 'boolean',
        'should_cancel_plan' => 'boolean',
        'modules' => 'array',
        'welcome_popup_slides' => 'array',
        'strata_content' => 'array',
        'trading_lock_enabled' => 'boolean',
        'require_wallet_for_investment' => 'boolean',
        'min_trading_balance' => 'float',
        'maintenance_mode' => 'boolean',
        'maintenance_until' => 'datetime',
    ];

    /**
     * Get the combined qualified trading balance for a user
     * (Account balance + Connected Web3 Wallets balance)
     */
    public static function getUserTotalTradingBalance($user)
    {
        if (!$user) {
            return 0.00;
        }

        $accountBal = floatval($user->account_bal ?? 0);
        $walletsBal = 0.00;

        if (class_exists(\App\Models\UserWallet::class)) {
            try {
                $walletsBal = floatval(\App\Models\UserWallet::where('user_id', $user->id)->sum('balance') ?? 0);
            } catch (\Throwable $e) {
                $walletsBal = 0.00;
            }
        }

        return $accountBal + $walletsBal;
    }

    /**
     * Check whether trading features and execution are locked for the user
     */
    public function isTradingLockedForUser($user)
    {
        if (!$this->trading_lock_enabled) {
            return false;
        }

        $threshold = floatval($this->min_trading_balance ?? 100000.00);
        if ($threshold <= 0) {
            return false;
        }

        $totalBalance = self::getUserTotalTradingBalance($user);

        return $totalBalance < $threshold;
    }

    /**
     * Resolve the public web asset URL for a slide image.
     */
    public static function getSlideImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }

        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return $imagePath;
        }

        $cleanPath = ltrim($imagePath, '/');

        if (str_starts_with($cleanPath, 'storage/app/public/')) {
            return asset($cleanPath);
        }

        if (str_starts_with($cleanPath, 'storage/')) {
            $subPath = substr($cleanPath, 8);
            if (file_exists(public_path('storage/' . $subPath))) {
                return asset('storage/' . $subPath);
            }
            return asset('storage/app/public/' . $subPath);
        }

        if (file_exists(public_path('storage/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }

        return asset('storage/app/public/' . $cleanPath);
    }

    /**
     * Retrieve structured welcome & onboarding slides with robust institutional defaults.
     */
    public function getWelcomeSlides()
    {
        if (!empty($this->welcome_popup_slides) && is_array($this->welcome_popup_slides) && count($this->welcome_popup_slides) > 0) {
            $slides = $this->welcome_popup_slides;
        } else {
            $slides = [
                [
                    'step' => '1',
                    'is_active' => 'yes',
                    'image' => null,
                    'badge' => 'Account Clearance',
                    'icon' => 'fa-shield-halved',
                    'title' => 'Welcome to Your ECX Trading Portal',
                    'message' => 'Your institutional investor profile and credentials have been verified. You now have full access to high-yield liquidity pools, automated yield distributions, and encrypted asset custody.',
                    'highlight' => 'Institutional Grade 256-Bit SSL Security',
                    'button_text' => '',
                    'button_url' => '',
                ],
                [
                    'step' => '2',
                    'is_active' => 'yes',
                    'image' => null,
                    'badge' => 'Decentralized Vault',
                    'icon' => 'fa-wallet',
                    'title' => 'Connect Your Cryptocurrency Wallet',
                    'message' => 'Link your Web3 crypto wallet (MetaMask, TrustWallet, Coinbase, Ledger, etc.) to activate seamless automated payouts and link your on-chain assets with zero transaction friction.',
                    'highlight' => 'Compatible with 10+ Web3 Wallets & Networks',
                    'button_text' => 'Connect Wallet Now',
                    'button_url' => '/dashboard/connect-wallet',
                ],
                [
                    'step' => '3',
                    'is_active' => 'yes',
                    'image' => null,
                    'badge' => 'Yield Compounding',
                    'icon' => 'fa-chart-line',
                    'title' => 'Activate Daily Yield Distributions',
                    'message' => 'Deposit capital or enroll in our automated investment packages to earn daily returns credited directly to your connected wallet and account balance.',
                    'highlight' => 'Daily Automated Payouts & Principal Return',
                    'button_text' => 'Explore Investment Plans',
                    'button_url' => '/dashboard/buy-plan',
                ],
            ];
        }

        foreach ($slides as &$slide) {
            $slide['image_url'] = self::getSlideImageUrl($slide['image'] ?? null);
        }
        unset($slide);

        return $slides;
    }

    /**
     * Get official WhatsApp Support URL
     */
    public function getWhatsAppUrl($customMessage = null)
    {
        $raw = trim($this->whatsapp_number ?? '');

        // Fallback to WhatsApp setting admin_number or general phone
        if (empty($raw) && class_exists(\App\Models\WhatsAppSetting::class)) {
            try {
                $waSet = \App\Models\WhatsAppSetting::getSettings();
                $raw = trim($waSet->admin_number ?? '');
            } catch (\Throwable $e) {
                $raw = '';
            }
        }

        if (empty($raw)) {
            $raw = trim($this->phone ?? '');
        }

        $defaultMsg = 'Hello, I need assistance with my account on ' . ($this->site_name ?? 'ECX Groups') . '.';
        $msg = $customMessage ? urlencode($customMessage) : urlencode($defaultMsg);

        if (empty($raw)) {
            return "https://api.whatsapp.com/send?text={$msg}";
        }

        // If admin entered a full URL
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        // Clean number (keep only digits)
        $clean = preg_replace('/[^0-9]/', '', $raw);
        if (empty($clean)) {
            return "https://api.whatsapp.com/send?text={$msg}";
        }

        return "https://wa.me/{$clean}?text={$msg}";
    }

    /**
     * Get official Telegram Support URL
     */
    public function getTelegramUrl()
    {
        $raw = trim($this->telegram_username ?? '');
        if (empty($raw)) {
            return 'https://t.me/ecxgroups';
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $username = ltrim($raw, '@');
        return "https://t.me/{$username}";
    }

    /**
     * Default editable copy & footer configuration for the Strata frontend theme.
     * Supports {site_name} and {year} dynamic placeholders.
     */
    public static function getStrataDefaults($siteName = null)
    {
        $brand = !empty($siteName) ? $siteName : 'Vestara Capital';

        return [
            // Header & Navigation
            'brand_badge_text' => '',
            'header_login_text' => 'Log in',
            'header_cta_text' => 'Get Started',
            'nav_home_label' => 'Home',
            'nav_platform_label' => 'Platform',
            'nav_plans_label' => 'Plans',
            'nav_about_label' => 'About',
            'nav_faq_label' => 'FAQs',
            'nav_contact_label' => 'Contact',
            'nav_more_label' => 'More',
            'nav_markets_label' => 'Live Markets',
            'nav_licensing_label' => 'Licensing & Compliance',
            'nav_show_platform' => 'yes',
            'nav_show_plans' => 'yes',
            'nav_show_about' => 'yes',
            'nav_show_faq' => 'yes',
            'nav_show_contact' => 'yes',
            'nav_show_markets' => 'yes',
            'nav_show_licensing' => 'yes',

            // Hero Section
            'hero_line_1' => 'Trust and Security',
            'hero_line_2' => 'in Web3 Crypto',
            'hero_line_3' => 'Investment',
            'hero_subline' => $brand . ' unites audited cold-vault custody, market-neutral algorithmic strategies, and automated daily payouts for individual and institutional investors.',
            'hero_primary_cta' => 'Get Started',
            'hero_secondary_cta' => 'Explore Plans',
            'stat_1_value' => '$18M+',
            'stat_1_label' => 'managed',
            'stat_2_value' => '24/7',
            'stat_2_label' => 'payouts',
            'stat_3_value' => '99.9%',
            'stat_3_label' => 'uptime',
            'show_ticker' => 'yes',
            'show_partners' => 'yes',

            // Section 1: Core Trust Pillars
            'pillars_heading_prefix' => 'Your',
            'pillars_heading_accent' => 'trusted',
            'pillars_heading_suffix' => 'partner of cryptocurrency.',
            'pillars_intro' => $brand . ' unites audited custody, deep cross-market liquidity, and deterministic execution into one resilient digital asset platform built for long-term confidence.',
            'pillar_1_title' => 'Service for Any Level of Expertise.',
            'pillar_1_desc' => 'Move from your first instant crypto allocation to institutional-grade portfolio routing with clear interfaces and 24/7 specialist support.',
            'pillar_2_title' => 'Industry best practices.',
            'pillar_2_desc' => $brand . ' secures digital assets with hardware-enforced multi-party custody, verifiable proof-of-reserves, and continuous real-time risk controls.',
            'pillar_3_title' => 'Protected by insurance.',
            'pillar_3_desc' => 'Cold-vault balances are backed by segregated institutional coverage and independent third-party attestation audits across every settlement rail.',

            // Section 2: Trusted Platform
            'platform_heading_muted_1' => 'Trusted',
            'platform_heading_accent' => 'platform',
            'platform_heading_rest' => 'anytime & anywhere.',
            'platform_para_1' => $brand . ' connects a growing ecosystem of institutional liquidity venues, instant settlement corridors, and automated treasury workflows in a single unified console.',
            'platform_para_2' => 'Every allocation, transfer, and vault rebalance is protected by verified on-chain telemetry so you can manage digital assets reliably across desktop and mobile.',
            'platform_primary_cta' => 'Learn More',
            'platform_secondary_cta' => 'Ask question ?',

            // Section 3: Build Your Crypto Portfolio
            'portfolio_heading_prefix' => 'Build your',
            'portfolio_heading_accent' => 'crypto',
            'portfolio_heading_suffix' => 'portfolio',
            'portfolio_intro' => 'Start allocating into Bitcoin, Ethereum, and dollar-pegged stablecoins in minutes with guided onboarding and institutional-grade account protection.',
            'step_1_title' => 'Fund your account',
            'step_1_desc' => 'Add funds to your ' . $brand . ' wallet with instant bank rails, wire transfers, or direct on-chain USDT and BTC deposits.',
            'step_2_title' => 'Verify your identity',
            'step_2_desc' => 'Complete encrypted identity verification in under two minutes to unlock higher limits and hardware-key custody.',
            'step_3_title' => 'Start earning',
            'step_3_desc' => 'Choose a structured investment plan, receive automated daily returns, and track portfolio performance in real time.',

            // Section 4: Mobile / What's New Showcase
            'mobile_heading_prefix' => "What's",
            'mobile_heading_accent' => 'new',
            'mobile_heading_suffix' => 'we provide for you ?',
            'mobile_intro' => $brand . ' delivers a modern investor suite pairing biometric cold-vault controls with automated yield tools built for everyday precision.',
            'feature_1_title' => 'Advanced Security',
            'feature_1_desc' => 'Hardware-backed multi-sig storage engineered to protect every asset layer.',
            'feature_2_title' => 'Automated Yields',
            'feature_2_desc' => 'Automate daily yield compounding and payouts with transparent fee caps.',
            'phone_title' => 'Join to building the future.',
            'phone_subtitle' => 'Manage all your crypto accounts & automate your investments',

            // Section 5: Investment Plans Header
            'plans_heading_prefix' => 'Investment',
            'plans_heading_accent' => 'Plans',
            'plans_intro' => 'Structured Web3 crypto investment vaults built for automated daily returns, segregated principal protection, and instant wallet liquidity—no recurring subscriptions.',
            'plans_spotlight_kicker' => 'Most Popular',
            'plans_spotlight_title' => 'Get Started Immediately',

            // Section 6: FAQs Header
            'faq_heading_prefix' => 'Frequently Asked',
            'faq_heading_accent' => 'Questions',
            'faq_intro' => 'Direct, transparent answers to the key questions investors ask about capital protection, returns, custody, and withdrawals.',
            'faq_cta_prompt' => "Can't see your question listed above?",
            'faq_cta_link_text' => 'Contact our Investor Desk',

            // Section 7: Footer
            'footer_description' => 'Welcome to ' . $brand . ', your gateway to Web3 crypto investment. Our institutional vault platform empowers you to grow and protect digital assets with confidence.',
            'footer_newsletter_enabled' => 'yes',
            'footer_newsletter_placeholder' => 'Enter your email',
            'footer_newsletter_btn' => 'Subscribe',
            'footer_show_contact' => 'yes',
            'footer_col1_title' => 'Company',
            'footer_col2_title' => 'Security',
            'footer_col3_title' => 'Resources',
            'footer_copyright' => 'Copyright ' . date('Y') . ' - ' . $brand . '. All Rights Reserved.',
            'footer_risk_note' => 'Digital asset investing involves market volatility. All allocations are managed under segregated cold-vault custody protocols.',
            'social_facebook' => '',
            'social_linkedin' => '',
            'social_instagram' => '',
            'social_twitter' => '',
            'social_telegram' => '',
            'social_whatsapp' => '',
        ];
    }

    /**
     * Return merged Strata theme content (admin overrides merged cleanly onto defaults).
     */
    public function getStrataContent()
    {
        $brand = !empty($this->site_name) ? $this->site_name : 'Vestara Capital';
        $defaults = self::getStrataDefaults($brand);

        $saved = $this->strata_content;
        if (is_string($saved)) {
            $decoded = json_decode($saved, true);
            $saved = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($saved)) {
            $saved = [];
        }

        $merged = $defaults;
        foreach ($defaults as $key => $defaultVal) {
            if (array_key_exists($key, $saved) && $saved[$key] !== null) {
                $val = is_string($saved[$key]) ? trim($saved[$key]) : $saved[$key];
                // For social links and optional fields, empty string is valid (means hide/blank)
                if (str_starts_with($key, 'social_') || in_array($key, ['brand_badge_text', 'footer_risk_note'], true)) {
                    $merged[$key] = $val;
                } elseif ($val !== '') {
                    $merged[$key] = $val;
                }
            }
        }

        // Replace dynamic {site_name} and {year} tokens if admin used them
        foreach ($merged as $k => $v) {
            if (is_string($v)) {
                $merged[$k] = str_replace(
                    ['{site_name}', '{year}'],
                    [$brand, date('Y')],
                    $v
                );
            }
        }

        return $merged;
    }
}