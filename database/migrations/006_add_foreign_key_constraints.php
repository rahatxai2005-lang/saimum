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
        // Add foreign key constraints after all tables are created
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_id')->references('id')->on('users')->onDelete('set null');
        });

        // Applications table already has foreign keys defined in its creation migration

        // Workshops table already has foreign keys defined in its creation migration

        // Workshop enrollments table already has foreign keys defined in its creation migration
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Workshop enrollments foreign keys handled in table creation

        // Workshops foreign keys handled in table creation

        // Applications foreign keys handled in table creation

        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });
    }
};