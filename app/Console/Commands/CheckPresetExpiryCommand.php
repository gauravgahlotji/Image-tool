<?php

namespace App\Console\Commands;

use App\Models\ExamPreset;
use Illuminate\Console\Command;

class CheckPresetExpiryCommand extends Command
{
    protected $signature = 'toolnest:check-preset-expiry';
    protected $description = 'Mark expired exam presets automatically when their expiry date passes.';

    public function handle(): int
    {
        $updated = ExamPreset::where('preset_status', 'published')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now()->toDateString())
            ->update(['preset_status' => 'expired']);

        $this->info("Marked {$updated} expired exam preset(s).");
        return self::SUCCESS;
    }
}
