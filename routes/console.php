<?php

use App\Console\Commands\CheckPresetExpiryCommand;
use App\Console\Commands\CleanupTempFilesCommand;
use App\Console\Commands\ContentReviewRemindersCommand;
use Illuminate\Support\Facades\Artisan;

Artisan::command('toolnest:health', function () {
    $this->info('ToolNest India scheduler online.');
});
