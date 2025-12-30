<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('music', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('artist_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('genre_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('language_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('album_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('year')->nullable();
            $table->string('thumbnail')->nullable();
            $table->text('embed_code')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_trending')->default(0);
            $table->boolean('is_latest')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music');
    }
};
