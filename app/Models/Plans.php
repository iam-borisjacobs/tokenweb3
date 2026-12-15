<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plans extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['image_url', 'fallback_image_url'];

    /**
     * Resolve the category-appropriate fallback image URL.
     */
    public function getFallbackImageUrlAttribute()
    {
        $fallback = $this->isTruck() ? 'truck_logistics_fleet.jpg' : 'plan_gold_ecx.jpg';
        return asset('themes/ecx/assets/images/plans/' . $fallback);
    }

    /**
     * Resolve the public web asset URL for the plan's picture.
     */
    public function getImageUrlAttribute()
    {
        $defaultTruck = 'truck_logistics_fleet.jpg';
        $defaultCrypto = 'plan_gold_ecx.jpg';
        $fallback = $this->isTruck() ? $defaultTruck : $defaultCrypto;

        if (empty($this->image)) {
            return asset('themes/ecx/assets/images/plans/' . $fallback);
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        $clean = ltrim($this->image, '/');
        $baseName = basename($clean);

        // 1. Tracked ECX theme plan image (committed to Git, directly accessible on Herd & cPanel)
        if (file_exists(base_path('themes/ecx/assets/images/plans/' . $baseName)) || file_exists(public_path('themes/ecx/assets/images/plans/' . $baseName))) {
            return asset('themes/ecx/assets/images/plans/' . $baseName);
        }

        // 2. Public storage symlink path
        if (file_exists(public_path('storage/' . $clean))) {
            return asset('storage/' . $clean);
        }

        // 3. Public storage photos folder
        if (file_exists(public_path('storage/photos/' . $baseName))) {
            return asset('storage/photos/' . $baseName);
        }

        // 4. Direct storage/app/public path (accessible via LocalValetDriver & cPanel root)
        if (file_exists(base_path('storage/app/public/' . $clean))) {
            return asset('storage/app/public/' . $clean);
        }

        if (file_exists(base_path('storage/app/public/photos/' . $baseName))) {
            return asset('storage/app/public/photos/' . $baseName);
        }

        // 5. Direct public/photos/ folder
        if (file_exists(public_path('photos/' . $baseName)) || file_exists(base_path('public/photos/' . $baseName))) {
            return asset('photos/' . $baseName);
        }

        // 6. Fallback asset
        if (file_exists(base_path('themes/ecx/assets/images/plans/' . $fallback)) || file_exists(public_path('themes/ecx/assets/images/plans/' . $fallback))) {
            return asset('themes/ecx/assets/images/plans/' . $fallback);
        }

        return asset('themes/ecx/assets/images/plans/' . $baseName);
    }

    /**
     * Check if this is a Truck / Real-World Asset plan.
     * Explicit category always takes precedence over legacy type so plan conversions reflect immediately.
     */
    public function isTruck()
    {
        $cat = strtolower(trim((string) ($this->category ?? '')));
        if ($cat !== '') {
            return in_array($cat, ['truck', 'asset', 'trucks', 'assets'], true);
        }
        $type = strtolower(trim((string) ($this->type ?? '')));
        return in_array($type, ['truck', 'asset', 'trucks', 'assets'], true);
    }

    /**
     * Get a human-readable category badge label.
     */
    public function getCategoryLabelAttribute()
    {
        return $this->isTruck() ? 'Trucking & Assets' : 'Crypto & Trading';
    }

    /**
     * Resolve frontend plan category visibility from platform feature modules.
     */
    public static function resolveFrontendVisibility($settings): array
    {
        $mod = is_array($settings->modules ?? null) ? $settings->modules : [];
        $isInvestmentActive = !array_key_exists('investment', $mod) || !empty($mod['investment']);
        $showCrypto = array_key_exists('investment_crypto', $mod)
            ? !empty($mod['investment_crypto'])
            : $isInvestmentActive;
        $showTruck = array_key_exists('investment_truck', $mod)
            ? !empty($mod['investment_truck'])
            : true;

        return [
            'crypto' => $showCrypto,
            'truck' => $showTruck,
        ];
    }

    /**
     * Filter plans for frontend display based on active platform feature modules.
     */
    public static function filterForFrontend($plans, $settings)
    {
        $collection = $plans instanceof \Illuminate\Support\Collection ? $plans : collect($plans);
        $vis = self::resolveFrontendVisibility($settings);

        $filtered = $collection->filter(function ($p) use ($vis) {
            $isTruck = method_exists($p, 'isTruck')
                ? $p->isTruck()
                : (strtolower(trim((string) ($p->category ?? ''))) === 'truck');
            return $isTruck ? $vis['truck'] : $vis['crypto'];
        })->values();

        if ($filtered->isEmpty() && $collection->isNotEmpty() && ($vis['crypto'] || $vis['truck'])) {
            return $collection->values();
        }

        return $filtered;
    }

    /**
     * Format increment rate cleanly without stripping significant trailing zeros from integers (e.g. 20 -> +20%).
     */
    public static function formatRateDisplay($plan, string $currency = '$'): string
    {
        $isPct = strtolower((string) ($plan->increment_type ?? 'Percentage')) === 'percentage';
        $amt = (float) ($plan->increment_amount ?? 0);
        if (fmod($amt, 1.0) == 0.0) {
            $formatted = number_format($amt, 0, '.', '');
        } else {
            $formatted = rtrim(rtrim(number_format($amt, 4, '.', ''), '0'), '.');
        }
        return $isPct ? ('+' . $formatted . '%') : ('+' . $currency . number_format($amt));
    }
}
