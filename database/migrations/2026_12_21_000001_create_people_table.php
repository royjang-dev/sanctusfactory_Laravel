<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lab people as structured records (the old site kept them as hand-written HTML pages).
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('status', 30)->index();      // member, alumni, associate_professor, visiting
            $table->string('group')->nullable();        // e.g. "Ph.D Course", "M.S.", "Postdoctoral Researcher"
            $table->string('name');
            $table->string('note')->nullable();         // e.g. "Lab Leader", "Ph.D. (2005)", "2014.7.1 ~ 2014.8.31"
            $table->string('photo')->nullable();
            $table->string('email')->nullable();
            $table->string('homepage')->nullable();
            $table->string('research_interest')->nullable();
            $table->string('thesis', 500)->nullable();
            $table->string('affiliation')->nullable();  // current office / university
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
