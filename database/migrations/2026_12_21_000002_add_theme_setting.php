<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Public site theme: "classic" (old look) or "modern" (Phase 2). Visitors can preview with ?theme=modern.
        DB::table('settings')->insertOrIgnore(['key' => 'theme', 'value' => json_encode(['public' => 'classic']), 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'theme')->delete();
    }
};
