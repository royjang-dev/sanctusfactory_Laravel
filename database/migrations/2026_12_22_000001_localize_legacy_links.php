<?php

use App\Support\LegacyContent;
use Illuminate\Database\Migrations\Migration;

// One-off for databases imported before legacy:import did this itself.
return new class extends Migration
{
    public function up(): void
    {
        LegacyContent::localizeLinks();
    }

    public function down(): void
    {
        // Relative links work everywhere; nothing to undo.
    }
};
