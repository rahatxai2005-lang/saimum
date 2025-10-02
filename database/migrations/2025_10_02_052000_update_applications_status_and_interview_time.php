<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('applications')) {
            // Add interview_time if missing
            if (!Schema::hasColumn('applications', 'interview_time')) {
                Schema::table('applications', function (Blueprint $table) {
                    $table->time('interview_time')->nullable()->after('interview_date');
                });
            }

            // Relax status enum to VARCHAR to align with application statuses used in code
            if (Schema::hasColumn('applications', 'status')) {
                DB::statement("ALTER TABLE applications MODIFY status VARCHAR(32) NOT NULL DEFAULT 'pending'");
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('applications')) {
            // Attempt to revert status to original enum set (best effort based on initial migration)
            if (Schema::hasColumn('applications', 'status')) {
                DB::statement("ALTER TABLE applications MODIFY status ENUM('pending','under_review','interview_selected','interview_completed','selected','rejected') NOT NULL DEFAULT 'pending'");
            }

            if (Schema::hasColumn('applications', 'interview_time')) {
                Schema::table('applications', function (Blueprint $table) {
                    $table->dropColumn('interview_time');
                });
            }
        }
    }
};
