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
        Schema::create('preparation_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('preparation_track_id')->index();
            $table->string('title');
            $table->string('type');
            $table->string('difficulty')->default('beginner');
            $table->unsignedSmallInteger('duration_minutes')->default(15);
            $table->unsignedTinyInteger('passing_score')->default(60);
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preparation_tests');
    }
};
