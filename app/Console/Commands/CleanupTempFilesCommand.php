<?php

namespace App\Console\Commands;

use App\Services\Files\SecureFileService;
use Illuminate\Console\Command;

class CleanupTempFilesCommand extends Command
{
    protected $signature = 'toolnest:cleanup-temp-files';
    protected $description = 'Delete expired temporary uploads and processed documents from private storage.';

    public function handle(SecureFileService $files): int
    {
        $purged = $files->purgeExpiredFiles();
        $this->info("Purged {$purged} expired temporary file(s).");
        return self::SUCCESS;
    }
}
