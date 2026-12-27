<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_articles', function (Blueprint $table) {
            $table->id();
            $table->string('content_uid', 32)->unique(); // Unique Content ID e.g. TN-CMS-0001
            $table->string('article_type', 40)->default('tool_guide'); // tool_guide | blog | legal_page
            $table->foreignId('tool_id')->nullable()->constrained('tools')->nullOnDelete();
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title', 220);
            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->json('schema_json_ld')->nullable();
            $table->longText('introduction')->nullable();
            $table->longText('purpose_benefits')->nullable();
            $table->longText('indian_exam_use_cases')->nullable();
            $table->longText('exam_instructions')->nullable();
            $table->longText('file_specifications')->nullable();
            $table->longText('step_by_step_guide')->nullable();
            $table->longText('common_mistakes')->nullable();
            $table->longText('troubleshooting')->nullable();
            $table->longText('privacy_information')->nullable();
            $table->json('faqs')->nullable();
            $table->longText('body_html')->nullable();
            $table->unsignedInteger('word_count')->default(0);
            $table->decimal('similarity_score', 5, 2)->default(0.00);
            $table->string('status', 40)->default('draft')->index(); // draft | in_review | approved | published | archived
            $table->date('last_verified_date')->nullable();
            $table->date('next_review_reminder_date')->nullable()->index();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('content_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_article_id')->constrained('content_articles')->cascadeOnDelete();
            $table->foreignId('official_source_id')->nullable()->constrained('official_sources')->nullOnDelete();
            $table->string('citation_title', 220);
            $table->string('citation_url', 500);
            $table->date('verified_on')->nullable();
            $table->timestamps();
        });

        Schema::create('content_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_article_id')->constrained('content_articles')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 40); // approved | changes_requested | rejected
            $table->decimal('checked_similarity_percent', 5, 2)->default(0.00);
            $table->boolean('originality_verified')->default(false);
            $table->boolean('official_sources_checked')->default(false);
            $table->text('review_notes');
            $table->timestamp('reviewed_at');
            $table->timestamps();
        });

        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_article_id')->constrained('content_articles')->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('word_count')->default(0);
            $table->longText('snapshot_json');
            $table->string('change_note', 255)->nullable();
            $table->timestamps();

            $table->unique(['content_article_id', 'revision_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_revisions');
        Schema::dropIfExists('content_reviews');
        Schema::dropIfExists('content_sources');
        Schema::dropIfExists('content_articles');
    }
};
