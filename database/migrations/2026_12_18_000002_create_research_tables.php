<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // g5_research_section: Physical AI, Computer Vision, ...
        Schema::create('research_areas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('thumbnail')->nullable();
            $table->integer('sort_order')->default(0);
            $table->unsignedInteger('legacy_id')->nullable()->unique();
            $table->timestamps();
        });

        // g5_research_section_item: topics inside an area (detail pages).
        Schema::create('research_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_area_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->integer('sort_order')->default(0);
            $table->unsignedInteger('legacy_id')->nullable()->unique();
            $table->timestamps();
        });

        // c_language_model, c_machine_learning, c_reinforcement_learning, c_speech_processing, computer_vision.
        Schema::create('research_articles', function (Blueprint $table) {
            $table->id();
            $table->string('field', 40)->index(); // language_model | machine_learning | reinforcement_learning | speech_processing | computer_vision
            $table->string('category')->nullable();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->string('legacy_table', 60)->nullable();
            $table->unsignedInteger('legacy_id')->nullable();
            $table->timestamps();
            $table->unique(['legacy_table', 'legacy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_articles');
        Schema::dropIfExists('research_topics');
        Schema::dropIfExists('research_areas');
    }
};
