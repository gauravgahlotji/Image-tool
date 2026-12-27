<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_presets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained('document_types')->restrictOnDelete();
            $table->string('preset_code', 100)->unique();
            $table->string('title', 180);
            $table->string('processing_mode', 40)->default('upload_required'); // upload_required | live_capture_required | not_required | manual_review
            $table->string('preset_status', 40)->default('draft')->index(); // draft | manual_verification_required | published | expired | archived
            $table->unsignedInteger('current_version_number')->default(1);
            $table->date('last_verified_date')->nullable();
            $table->date('expiry_date')->nullable()->index();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['exam_session_id', 'document_type_id'], 'uniq_session_doc_preset');
            $table->index(['exam_id', 'preset_status']);
        });

        Schema::create('preset_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_preset_id')->constrained('exam_presets')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->foreignId('official_source_id')->nullable()->constrained('official_sources')->nullOnDelete();
            $table->date('notification_date')->nullable();
            $table->string('applicable_session_label', 120);
            $table->string('status', 40)->default('draft');
            $table->text('change_summary')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['exam_preset_id', 'version_number']);
        });

        Schema::create('preset_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preset_version_id')->constrained('preset_versions')->cascadeOnDelete();
            $table->unsignedInteger('min_width_px')->nullable();
            $table->unsignedInteger('max_width_px')->nullable();
            $table->unsignedInteger('min_height_px')->nullable();
            $table->unsignedInteger('max_height_px')->nullable();
            $table->unsignedInteger('min_file_size_kb')->nullable();
            $table->unsignedInteger('max_file_size_kb')->nullable();
            $table->json('allowed_formats'); // e.g. ["jpg","jpeg"]
            $table->unsignedSmallInteger('dpi_required')->nullable();
            $table->string('aspect_ratio', 30)->nullable(); // e.g. "3.5:4.5" or "1:1"
            $table->boolean('allow_manual_crop')->default(true);
            $table->text('background_instructions')->nullable();
            $table->text('live_capture_instructions')->nullable();
            $table->text('candidate_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('preset_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preset_version_id')->constrained('preset_versions')->cascadeOnDelete();
            $table->foreignId('official_source_id')->constrained('official_sources')->restrictOnDelete();
            $table->foreignId('verifier_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 40); // verified | rejected | manual_review
            $table->text('verification_notes');
            $table->timestamp('verified_at');
            $table->timestamps();
        });

        Schema::create('preset_change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_preset_id')->constrained('exam_presets')->cascadeOnDelete();
            $table->foreignId('preset_version_id')->nullable()->constrained('preset_versions')->nullOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->json('before_payload')->nullable();
            $table->json('after_payload')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['exam_preset_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preset_change_logs');
        Schema::dropIfExists('preset_verifications');
        Schema::dropIfExists('preset_rules');
        Schema::dropIfExists('preset_versions');
        Schema::dropIfExists('exam_presets');
    }
};
