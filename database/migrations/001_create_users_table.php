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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('applicant'); // applicant, workshop_student, student, department_editor, department_head, central_editor, director
            $table->string('application_number')->nullable()->unique(); // SRI-**** format
            $table->string('status')->default('active'); // active, inactive, suspended
            $table->unsignedBigInteger('department_id')->nullable();
            $table->json('permissions')->nullable(); // Additional permissions
            $table->string('avatar')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            
            $table->index(['role', 'status']);
            $table->index('application_number');
            $table->index('department_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};