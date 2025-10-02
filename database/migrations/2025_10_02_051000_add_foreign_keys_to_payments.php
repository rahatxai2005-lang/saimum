<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payments')) {
            return;
        }

        // Clean up orphan references before adding foreign keys
        DB::statement('UPDATE payments p LEFT JOIN users u ON p.user_id = u.id SET p.user_id = NULL WHERE p.user_id IS NOT NULL AND u.id IS NULL');
        DB::statement('UPDATE payments p LEFT JOIN applications a ON p.application_id = a.id SET p.application_id = NULL WHERE p.application_id IS NOT NULL AND a.id IS NULL');
        DB::statement('UPDATE payments p LEFT JOIN workshop_enrollments we ON p.workshop_enrollment_id = we.id SET p.workshop_enrollment_id = NULL WHERE p.workshop_enrollment_id IS NOT NULL AND we.id IS NULL');

        Schema::table('payments', function (Blueprint $table) {
            // Add foreign key constraints with onDelete set to null for safety
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('set null');
            $table->foreign('workshop_enrollment_id')->references('id')->on('workshop_enrollments')->onDelete('set null');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            // Drop foreign keys (using column arrays for portability of constraint names)
            $table->dropForeign(['user_id']);
            $table->dropForeign(['application_id']);
            $table->dropForeign(['workshop_enrollment_id']);
        });
    }
};
