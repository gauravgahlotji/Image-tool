<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_library', function (Blueprint $table) {
            $table->id();
            $table->uuid('media_uuid')->unique();
            $table->string('disk', 40)->default('public');
            $table->string('file_path', 255);
            $table->string('original_name', 220);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->unsignedInteger('width_px')->nullable();
            $table->unsignedInteger('height_px')->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->string('caption', 255)->nullable();
            $table->string('category', 60)->default('general')->index();
            $table->string('sha256_hash', 64)->index();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('page_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('view_name', 140);
            $table->text('description')->nullable();
            $table->json('layout_defaults')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            $table->foreignId('page_template_id')->nullable()->constrained('page_templates')->nullOnDelete();
            $table->foreignId('featured_media_id')->nullable()->constrained('media_library')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 160)->unique();
            $table->string('status', 30)->default('draft')->index(); // draft | published | scheduled
            $table->string('visibility', 30)->default('public')->index(); // public | authenticated | pro_only | hidden
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->unsignedInteger('current_revision')->default(1);
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'sort_order']);
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('section_key', 64);
            $table->string('block_type', 40)->index(); // hero, heading, text, image, button, cards, tool_listing, exam_listing, blog_listing, faq, tables, advertisement, custom_html
            $table->string('title', 160)->nullable();
            $table->json('block_data'); // Validated JSON schema
            $table->json('responsive_config')->nullable(); // Desktop & mobile layout options
            $table->boolean('is_visible')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['page_id', 'sort_order']);
        });

        Schema::create('page_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('page_snapshot');
            $table->json('sections_snapshot');
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->unique(['page_id', 'revision_number']);
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('location', 40)->index(); // header | footer | sidebar | mobile | homepage | dashboard
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('link_type', 30)->default('internal_page'); // internal_page | internal_route | external_url | exam | tool
            $table->foreignId('page_id')->nullable()->constrained('pages')->nullOnDelete();
            $table->string('url', 500)->nullable();
            $table->string('icon_name', 60)->nullable();
            $table->boolean('open_in_new_tab')->default(false);
            $table->string('visibility_condition', 30)->default('all'); // all | guest | authenticated | pro
            $table->boolean('is_enabled')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['menu_id', 'parent_id', 'sort_order']);
        });

        Schema::create('design_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 80)->unique();
            $table->string('zone', 40)->index(); // header | footer | sidebar | homepage | reusable
            $table->string('name', 140);
            $table->json('desktop_settings');
            $table->json('mobile_settings');
            $table->json('blocks_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_sections');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('page_revisions');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('page_templates');
        Schema::dropIfExists('media_library');
    }
};
