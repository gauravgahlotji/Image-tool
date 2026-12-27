<?php

namespace App\Services\Affiliate;

use App\Models\AffiliateClick;
use App\Models\AffiliatePlacement;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AffiliateService
{
    public function placementsForZone(string $zone, ?string $categorySlug = null): Collection
    {
        $today = now()->toDateString();

        return AffiliatePlacement::with(['campaign.affiliate'])
            ->where('placement_zone', $zone)
            ->where('is_active', true)
            ->whereHas('campaign', function ($q) use ($today, $categorySlug) {
                $q->where('is_active', true)
                    ->where(function ($d) use ($today) {
                        $d->whereNull('starts_at')->orWhere('starts_at', '<=', $today);
                    })
                    ->where(function ($d) use ($today) {
                        $d->whereNull('ends_at')->orWhere('ends_at', '>=', $today);
                    })
                    ->when($categorySlug, function ($c) use ($categorySlug) {
                        $c->where(function ($sub) use ($categorySlug) {
                            $sub->whereNull('target_category_slug')->orWhere('target_category_slug', $categorySlug);
                        });
                    })
                    ->whereHas('affiliate', fn ($a) => $a->where('is_active', true));
            })
            ->orderBy('priority')
            ->get();
    }

    public function recordClick(AffiliatePlacement $placement, Request $request): string
    {
        AffiliateClick::create([
            'affiliate_campaign_id' => $placement->affiliate_campaign_id,
            'affiliate_placement_id' => $placement->id,
            'source_path' => substr((string) $request->headers->get('referer', '/'), 0, 250),
            'ip_hash' => hash('sha256', (string) $request->ip()),
            'user_agent_hash' => hash('sha256', (string) $request->userAgent()),
            'clicked_at' => now(),
        ]);

        return $placement->campaign->affiliate->affiliate_url;
    }
}
