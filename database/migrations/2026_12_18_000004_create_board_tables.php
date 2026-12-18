<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // g5_board: papers, media, project, project_2, activity, demovideo, inter_conferences.
        Schema::create('boards', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique(); // legacy bo_table
            $table->string('name');
            $table->string('skin', 40)->nullable(); // gallery | youtube | media | papers | basic ...
            $table->json('categories')->nullable();
            $table->string('read_role', 20)->default('guest');  // guest | member | admin
            $table->string('write_role', 20)->default('admin');
            $table->unsignedSmallInteger('per_page')->default(15);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Replaces the 7 g5_write_<board> tables.
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('posts')->cascadeOnDelete(); // comments
            $table->string('category')->nullable();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('author_name')->nullable();
            $table->string('link1')->nullable();
            $table->string('link2')->nullable();
            $table->json('extra')->nullable(); // legacy wr_1..wr_10
            $table->boolean('is_notice')->default(false);
            $table->boolean('is_secret')->default(false);
            $table->boolean('is_featured')->default(false); // legacy wr_ismain (shown on home)
            $table->unsignedInteger('views')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('legacy_id')->nullable();
            $table->timestamps();
            $table->unique(['board_id', 'legacy_id']);
        });

        // g5_board_file.
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('original_name');
            $table->string('path'); // relative to the uploads disk (public/data)
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('downloads')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('boards');
    }
};
