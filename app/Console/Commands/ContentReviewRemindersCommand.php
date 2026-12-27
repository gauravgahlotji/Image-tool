<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\ContentArticle;
use Illuminate\Console\Command;

class ContentReviewRemindersCommand extends Command
{
    protected $signature = 'toolnest:content-review-reminders';
    protected $description = 'Log reminders for editorial guides due for periodic verification.';

    public function handle(): int
    {
        $due = ContentArticle::where('status', 'published')
            ->whereNotNull('next_review_reminder_date')
            ->where('next_review_reminder_date', '<=', now()->toDateString())
            ->get();

        foreach ($due as $article) {
            ActivityLog::create([
                'event_type' => 'content_review_due',
                'subject_type' => ContentArticle::class,
                'subject_id' => $article->id,
                'description' => "Editorial article [{$article->content_uid}] due for periodic verification.",
                'created_at' => now(),
            ]);
        }

        $this->info('Checked ' . $due->count() . ' article(s) due for review.');
        return self::SUCCESS;
    }
}
