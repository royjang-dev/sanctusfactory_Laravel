<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Replaces the 8 g5_publications_* tables.
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            // international_conference | international_journal | domestic_conference | domestic_journal
            // international_patent | domestic_patent | software | book_chapter
            $table->string('type', 40)->index();
            // international_conference only: major_conference (old category 1), major_journal (3), general (2)
            $table->string('section', 40)->nullable()->index();
            $table->text('title');
            $table->text('authors')->nullable();
            $table->string('year', 4)->nullable()->index();
            $table->string('pdf_file')->nullable();   // uploaded file path
            $table->string('pdf_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('slides_url')->nullable();
            $table->string('dataset_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('openreview_url')->nullable();
            $table->string('project_url')->nullable();
            $table->integer('sort_order')->default(0)->index(); // higher shows first (legacy `order`)
            $table->boolean('is_visible')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->string('legacy_table', 60)->nullable();
            $table->unsignedInteger('legacy_id')->nullable();
            $table->timestamps();
            $table->unique(['legacy_table', 'legacy_id']);
        });

        // Replaces the text/color/background 1..5 columns.
        Schema::create('publication_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position')->default(1);
            $table->string('label', 100)->index();
            $table->string('text_color', 20)->nullable();
            $table->string('background_color', 20)->nullable();
        });

        // Replaces journal_page_manage: filter chips (fulltagN) and the tags each chip matches (matchingtagN_M).
        Schema::create('publication_filters', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->json('matching_tags')->nullable();
            $table->string('text_color', 20)->nullable();
            $table->string('background_color', 20)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_filters');
        Schema::dropIfExists('publication_tags');
        Schema::dropIfExists('publications');
    }
};
