<?php

namespace App\Policies;

use App\Models\ExamPreset;
use App\Models\User;

class ExamPresetPolicy
{
    public function update(User $user, ExamPreset $preset): bool
    {
        return $user->hasPermission('presets.edit');
    }

    public function publish(User $user, ExamPreset $preset): bool
    {
        // Only Exam Verifier, Admin, or Super Admin with presets.verify may publish official presets
        if (!$user->hasPermission('presets.verify')) {
            return false;
        }

        $current = $preset->currentVersion;
        return $current !== null && $current->official_source_id !== null;
    }
}
