<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('Register');
        Schema::dropIfExists('ratings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We don't want to recreate them as they were unused/incorrect.
        // But for completeness, one could add the create statements here.
        // For this cleanup task, leaving it empty is acceptable.
    }
};
