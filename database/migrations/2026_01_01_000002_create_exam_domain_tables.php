<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_boards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 160);
            $table->string('short_name', 60)->index();
            $table->string('official_website', 255)->nullable();
            $table->string('jurisdiction', 80)->default('National');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('exam_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_board_id')->constrained('exam_boards')->cascadeOnDelete();
            $table->foreignId('exam_category_id')->constrained('exam_categories')->restrictOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('name', 180);
            $table->string('short_name', 80)->index();
            $table->text('summary')->nullable();
            $table->string('official_portal_url', 255)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['exam_board_id', 'is_active']);
        });

        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->string('session_code', 60);
            $table->string('label', 120);
            $table->unsignedSmallInteger('exam_year')->index();
            $table->date('notification_date')->nullable();
            $table->date('application_start_date')->nullable();
            $table->date('application_end_date')->nullable();
            $table->boolean('is_current')->default(true)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['exam_id', 'session_code']);
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('media_kind', 30)->default('image'); // image | pdf | live_capture
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('official_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            $table->string('source_type', 40)->default('official_notification'); // official_notification | official_faq | application_instruction
            $table->string('title', 220);
            $table->string('reference_number', 120)->nullable();
            $table->string('official_url', 500);
            $table->date('published_date')->nullable();
            $table->string('archived_pdf_path', 255)->nullable();
            $table->string('checksum_sha256', 64)->nullable();
            $table->text('excerpt_notes')->nullable();
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['exam_id', 'published_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('official_sources');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('exam_sessions');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('exam_categories');
        Schema::dropIfExists('exam_boards');
    }
};
