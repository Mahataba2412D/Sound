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
        if (!Schema::hasTable('Register')) {
            Schema::create("Register" , function(Blueprint $table){
                $table->id("Unique_id");
                $table->string("User_name");
                $table->string("user_address");
                $table->bigInteger("User_contect");
                $table->string("User_email")->unique();
                $table->string("user_password");
                $table->string("user_role")->default("User");
                $table->timestamps();
           });
        }

        if (!Schema::hasTable('ratings')) {
            Schema::create('ratings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('music_id')->nullable()->constrained('music')->onDelete('cascade');
                $table->foreignId('video_id')->nullable()->constrained('videos')->onDelete('cascade');
                $table->tinyInteger('rating')->unsigned(); // 1-5
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Register');
        Schema::dropIfExists('ratings');
    }
};
