<?php

namespace App\Services\Content;

use App\Models\ContentArticle;
use App\Models\ContentReview;
use App\Models\ContentRevision;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class EditorialCmsService
{
    public function computeWordCount(ContentArticle $article): int
    {
        $combined = implode(' ', array_filter([
            $article->introduction,
            $article->purpose_benefits,
            $article->indian_exam_use_cases,
            $article->exam_instructions,
            $article->file_specifications,
            $article->step_by_step_guide,
            $article->common_mistakes,
            $article->troubleshooting,
            $article->privacy_information,
            strip_tags((string) $article->body_html),
        ]));

        $words = preg_split('/\s+/u', trim($combined), -1, PREG_SPLIT_NO_EMPTY);
        return is_array($words) ? count($words) : 0;
    }

    /**
     * Computes 4-gram Jaccard similarity against existing published/approved articles
     * to prevent templated or duplicate exam pages.
     */
    public function calculateMaxSimilarityPercent(ContentArticle $target): float
    {
        $targetShingles = $this->shingles($this->plainText($target));
        if (empty($targetShingles)) {
            return 0.0;
        }

        $maxSimilarity = 0.0;
        $others = ContentArticle::where('id', '!=', $target->id)
            ->whereIn('status', ['approved', 'published'])
            ->get();

        foreach ($others as $other) {
            $otherShingles = $this->shingles($this->plainText($other));
            if (empty($otherShingles)) {
                continue;
            }
            $intersection = count(array_intersect($targetShingles, $otherShingles));
            $union = count(array_unique(array_merge($targetShingles, $otherShingles)));
            $score = $union > 0 ? ($intersection / $union) * 100 : 0.0;
            if ($score > $maxSimilarity) {
                $maxSimilarity = $score;
            }
        }

        return round($maxSimilarity, 2);
    }

    public function saveRevision(ContentArticle $article, User $editor, string $note = ''): ContentRevision
    {
        $nextRev = ((int) $article->revisions()->max('revision_number')) + 1;
        $wordCount = $this->computeWordCount($article);
        $similarity = $this->calculateMaxSimilarityPercent($article);

        $article->update([
            'word_count' => $wordCount,
            'similarity_score' => $similarity,
        ]);

        return ContentRevision::create([
            'content_article_id' => $article->id,
            'revision_number' => $nextRev,
            'editor_id' => $editor->id,
            'word_count' => $wordCount,
            'snapshot_json' => json_encode($article->toArray(), JSON_THROW_ON_ERROR),
            'change_note' => Str::limit($note ?: 'Editorial revision saved', 250),
        ]);
    }

    public function approveAndPublish(ContentArticle $article, User $reviewer, string $notes): ContentArticle
    {
        $similarity = $this->calculateMaxSimilarityPercent($article);
        $threshold = (float) config('toolnest.similarity_threshold_percent', 18.0);

        if ($similarity > $threshold) {
            throw new InvalidArgumentException("Article similarity ({$similarity}%) exceeds threshold ({$threshold}%). Revise for originality before publishing.");
        }

        return DB::transaction(function () use ($article, $reviewer, $notes, $similarity) {
            ContentReview::create([
                'content_article_id' => $article->id,
                'reviewer_id' => $reviewer->id,
                'decision' => 'approved',
                'checked_similarity_percent' => $similarity,
                'originality_verified' => true,
                'official_sources_checked' => $article->sources()->exists() || $article->article_type === 'legal_page',
                'review_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            $article->update([
                'status' => 'published',
                'similarity_score' => $similarity,
                'approved_by' => $reviewer->id,
                'last_verified_date' => now()->toDateString(),
                'next_review_reminder_date' => now()->addDays(90)->toDateString(),
                'published_at' => now(),
            ]);

            return $article->fresh();
        });
    }

    private function plainText(ContentArticle $article): string
    {
        return mb_strtolower(trim(implode(' ', [
            $article->introduction,
            $article->purpose_benefits,
            $article->indian_exam_use_cases,
            $article->step_by_step_guide,
            strip_tags((string) $article->body_html),
        ])));
    }

    /**
     * @return array<int, string>
     */
    private function shingles(string $text): array
    {
        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($words) || count($words) < 4) {
            return [];
        }

        $shingles = [];
        $limit = count($words) - 4;
        for ($i = 0; $i <= $limit; $i++) {
            $shingles[] = $words[$i] . ' ' . $words[$i + 1] . ' ' . $words[$i + 2] . ' ' . $words[$i + 3];
        }

        return array_values(array_unique($shingles));
    }
}
