<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('source_job_id', 191)->nullable()->after('source');
            $table->string('source_country', 5)->nullable()->after('source_job_id');
            $table->decimal('salary_min', 12, 2)->nullable()->after('source_country');
            $table->decimal('salary_max', 12, 2)->nullable()->after('salary_min');
            $table->timestamp('posted_at')->nullable()->after('salary_max');
            $table->timestamp('last_synced_at')->nullable()->after('posted_at');
            $table->json('source_payload')->nullable()->after('last_synced_at');

            $table->unique('source_job_id');
            $table->index(['source', 'last_synced_at']);
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropUnique(['source_job_id']);
            $table->dropIndex(['source', 'last_synced_at']);
            $table->dropColumn([
                'source_job_id',
                'source_country',
                'salary_min',
                'salary_max',
                'posted_at',
                'last_synced_at',
                'source_payload',
            ]);
        });
    }
};
