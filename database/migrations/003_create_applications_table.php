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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number')->unique(); // SRI-**** format (1000-2000 range)
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->text('present_address');
            $table->text('permanent_address')->nullable();
            $table->string('nid_number')->nullable();
            $table->string('birth_certificate_number')->nullable();
            $table->string('educational_qualification');
            $table->string('institution')->nullable();
            $table->unsignedBigInteger('preferred_department_id');
            $table->string('preferred_course')->nullable();
            $table->text('previous_experience')->nullable();
            $table->text('why_join')->nullable();
            $table->enum('status', ['pending', 'under_review', 'interview_selected', 'interview_completed', 'selected', 'rejected'])->default('pending');
            $table->json('documents')->nullable(); // Store uploaded document paths
            $table->timestamp('interview_date')->nullable();
            $table->string('interview_venue')->nullable();
            $table->text('interview_notes')->nullable();
            $table->decimal('interview_score', 5, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('enrollment_link_token')->nullable(); // Encrypted enrollment link token
            $table->timestamp('enrollment_link_expires_at')->nullable();
            $table->boolean('enrolled')->default(false);
            $table->timestamp('enrolled_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('preferred_department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['application_number', 'status']);
            $table->index(['phone', 'email']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};