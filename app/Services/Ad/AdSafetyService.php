<?php

namespace App\Services\Ad;

use App\Models\AdPlacement;

class AdSafetyService
{
    public function canRenderInContext(string $context, bool $isEmptySearch = false, bool $isError = false): bool
    {
        if ($isEmptySearch || $isError) {
            return false;
        }

        $excluded = config('toolnest.ad_excluded_contexts', []);
        if (in_array($context, $excluded, true)) {
            return false;
        }

        if (!config('toolnest.adsense.enabled', false)) {
            return false;
        }

        return true;
    }

    public function getEnabledSlot(string $slotKey, string $context): ?AdPlacement
    {
        if (!$this->canRenderInContext($context)) {
            return null;
        }

        return AdPlacement::where('slot_key', $slotKey)->where('is_enabled', true)->first();
    }
}
