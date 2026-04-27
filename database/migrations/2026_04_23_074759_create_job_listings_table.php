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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('preparation_track_id')->nullable()->index();
            $table->string('title');
            $table->string('company');
            $table->string('location')->nullable();
            $table->string('employment_type')->nullable();
            $table->string('sector')->nullable();
            $table->string('experience_level')->nullable();
            $table->text('description')->nullable();
            $table->json('skills_required')->nullable();
            $table->string('application_url')->nullable();
            $table->string('source')->default('manual');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
