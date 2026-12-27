<?php

namespace App\Services\Preset;

use App\Models\ExamPreset;
use App\Models\OfficialSource;
use App\Models\PresetChangeLog;
use App\Models\PresetRule;
use App\Models\PresetVerification;
use App\Models\PresetVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PresetEngineService
{
    public function createNewVersion(
        ExamPreset $preset,
        array $ruleData,
        ?OfficialSource $source,
        User $actor,
        string $changeSummary,
        string $ipAddress = '127.0.0.1'
    ): PresetVersion {
        return DB::transaction(function () use ($preset, $ruleData, $source, $actor, $changeSummary, $ipAddress) {
            $nextNumber = $preset->current_version_number + 1;

            PresetVersion::where('exam_preset_id', $preset->id)->update(['is_current' => false]);

            $status = $source ? 'draft' : 'manual_verification_required';

            $version = PresetVersion::create([
                'exam_preset_id' => $preset->id,
                'version_number' => $nextNumber,
                'official_source_id' => $source?->id,
                'notification_date' => $source?->published_date,
                'applicable_session_label' => $preset->session->label,
                'status' => $status,
                'change_summary' => $changeSummary,
                'is_current' => true,
                'created_by' => $actor->id,
            ]);

            PresetRule::create(['preset_version_id' => $version->id] + $ruleData);

            $preset->update([
                'current_version_number' => $nextNumber,
                'preset_status' => $status,
            ]);

            PresetChangeLog::create([
                'exam_preset_id' => $preset->id,
                'preset_version_id' => $version->id,
                'actor_id' => $actor->id,
                'action' => 'version_created',
                'after_payload' => $ruleData,
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);

            return $version->load('rule', 'officialSource');
        });
    }

    public function verifyAndPublish(
        ExamPreset $preset,
        User $verifier,
        string $notes,
        string $ipAddress = '127.0.0.1'
    ): ExamPreset {
        $version = $preset->currentVersion()->with('officialSource')->first();
        if (!$version || !$version->official_source_id) {
            throw new InvalidArgumentException('Cannot publish an exam preset without a verified Official Source reference.');
        }

        return DB::transaction(function () use ($preset, $version, $verifier, $notes, $ipAddress) {
            PresetVerification::create([
                'preset_version_id' => $version->id,
                'official_source_id' => $version->official_source_id,
                'verifier_id' => $verifier->id,
                'decision' => 'verified',
                'verification_notes' => $notes,
                'verified_at' => now(),
            ]);

            $version->update(['status' => 'published']);
            $preset->update([
                'preset_status' => 'published',
                'last_verified_date' => now()->toDateString(),
                'published_by' => $verifier->id,
                'published_at' => now(),
            ]);

            PresetChangeLog::create([
                'exam_preset_id' => $preset->id,
                'preset_version_id' => $version->id,
                'actor_id' => $verifier->id,
                'action' => 'verified_and_published',
                'after_payload' => ['notes' => $notes],
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);

            return $preset->fresh();
        });
    }
}
