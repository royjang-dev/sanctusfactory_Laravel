<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // g5_content: static HTML pages (professor, members, lectures, research detail pages...).
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique(); // legacy co_id
            $table->string('title')->nullable();
            $table->string('seo_title')->nullable();
            $table->longText('content')->nullable();
            $table->longText('mobile_content')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        // One table for the small "card" lists that shared identical columns:
        // research_centers (home cards), publications_menu, biopage, biopage_gallery, icon_gallery.
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 40)->index();
            $table->string('title')->nullable();
            $table->string('subtitle1')->nullable();
            $table->string('subtitle2')->nullable();
            $table->string('subtitle3')->nullable();
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->text('content')->nullable();
            $table->string('type')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->string('legacy_table', 60)->nullable();
            $table->unsignedInteger('legacy_id')->nullable();
            $table->timestamps();
            $table->unique(['legacy_table', 'legacy_id']);
        });

        // g5_new_win popups.
        Schema::create('popups', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->longText('content')->nullable();
            $table->string('device', 10)->default('both');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedSmallInteger('hide_hours')->default(24);
            $table->integer('left')->default(10);
            $table->integer('top')->default(10);
            $table->integer('width')->default(450);
            $table->integer('height')->default(500);
            $table->timestamps();
        });

        // g5_shop_banner (used as site banners, not shop).
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('alt')->nullable();
            $table->string('image')->nullable();
            $table->string('url')->nullable();
            $table->string('position')->nullable();
            $table->string('caption1')->nullable(); // large headline
            $table->string('caption2')->nullable(); // second headline
            $table->string('caption3')->nullable(); // body text lines
            $table->string('caption4')->nullable();
            $table->string('caption5')->nullable();
            $table->string('device', 10)->default('both');
            $table->boolean('new_window')->default(false);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Key/value site settings: logo, professor CV, left menu style, publication page style, intranet link...
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // g5_visit_sum: daily visitor counts (raw g5_visit log is not migrated).
        Schema::create('daily_visits', function (Blueprint $table) {
            $table->date('date')->primary();
            $table->unsignedInteger('count')->default(0);
        });
    }

    public function down(): void
    {
        foreach (['daily_visits', 'settings', 'banners', 'popups', 'content_blocks', 'pages'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
