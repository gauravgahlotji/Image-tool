<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('name', 140);
            $table->string('module_name', 80)->index();
            $table->string('handler_class', 220);
            $table->text('short_description');
            $table->boolean('is_exam_priority')->default(false)->index();
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tool_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->nullable()->constrained('tools')->cascadeOnDelete();
            $table->string('setting_key', 100);
            $table->text('setting_value')->nullable();
            $table->string('value_type', 30)->default('string'); // string | integer | boolean | json
            $table->timestamps();

            $table->unique(['tool_id', 'setting_key']);
        });

        Schema::create('temporary_files', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 60)->default('temporary_processing');
            $table->string('stored_path', 255);
            $table->string('original_filename', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->string('sha256_hash', 64)->index();
            $table->string('purpose', 60)->default('tool_processing');
            $table->boolean('user_consented_save')->default(false);
            $table->timestamp('expires_at')->index();
            $table->timestamp('purged_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('processing_jobs', function (Blueprint $table) {
            $table->id();
            $table->uuid('job_uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('tool_id')->nullable()->constrained('tools')->nullOnDelete();
            $table->foreignId('exam_preset_id')->nullable()->constrained('exam_presets')->nullOnDelete();
            $table->foreignId('input_file_id')->nullable()->constrained('temporary_files')->nullOnDelete();
            $table->foreignId('output_file_id')->nullable()->constrained('temporary_files')->nullOnDelete();
            $table->string('status', 40)->default('pending')->index(); // pending | completed | failed | warning
            $table->json('output_metrics')->nullable(); // width, height, kb, dpi, format, validation_status
            $table->text('error_message')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();
        });

        Schema::create('tool_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained('tools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('exam_preset_id')->nullable()->constrained('exam_presets')->nullOnDelete();
            $table->string('session_hash', 64)->index();
            $table->string('status', 30)->default('success');
            $table->unsignedInteger('processing_ms')->default(0);
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('user_saved_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_preset_id')->nullable()->constrained('exam_presets')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'exam_id']);
        });

        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained('tools')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'tool_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('user_saved_exams');
        Schema::dropIfExists('tool_usages');
        Schema::dropIfExists('processing_jobs');
        Schema::dropIfExists('temporary_files');
        Schema::dropIfExists('tool_settings');
        Schema::dropIfExists('tools');
        Schema::dropIfExists('categories');
    }
};
