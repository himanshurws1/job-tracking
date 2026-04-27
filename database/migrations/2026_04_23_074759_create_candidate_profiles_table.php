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
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->json('skills')->nullable();
            $table->text('education')->nullable();
            $table->text('experience_summary')->nullable();
            $table->unsignedTinyInteger('total_experience_years')->default(0);
            $table->string('preferred_job_type')->nullable();
            $table->json('target_companies')->nullable();
            $table->json('preferred_domains')->nullable();
            $table->string('resume_path')->nullable();
            $table->longText('resume_text')->nullable();
            $table->text('ai_summary')->nullable();
            $table->boolean('is_resume_parsed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
