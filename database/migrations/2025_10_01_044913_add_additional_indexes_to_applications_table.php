<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            // Add indexes for better query performance
            $table->index('created_at');
            $table->index('updated_at');
            $table->index(['preferred_department_id', 'status']);
            $table->index(['date_of_birth']);
            $table->index(['gender']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['updated_at']);
            $table->dropIndex(['preferred_department_id', 'status']);
            $table->dropIndex(['date_of_birth']);
            $table->dropIndex(['gender']);
        });
    }
};