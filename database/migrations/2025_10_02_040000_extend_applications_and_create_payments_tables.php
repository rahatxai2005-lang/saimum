<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Extend applications table
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'selected_subjects')) {
                $table->json('selected_subjects')->nullable()->after('preferred_course');
            }
            if (!Schema::hasColumn('applications', 'registration_fee_total')) {
                $table->decimal('registration_fee_total', 10, 2)->nullable()->after('selected_subjects');
            }
            if (!Schema::hasColumn('applications', 'workshop_admission_paid_at')) {
                $table->timestamp('workshop_admission_paid_at')->nullable()->after('reviewed_at');
            }
            if (!Schema::hasColumn('applications', 'student_admission_paid_at')) {
                $table->timestamp('student_admission_paid_at')->nullable()->after('workshop_admission_paid_at');
            }
        });

        // Payments table
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('application_id')->nullable();
            $table->unsignedBigInteger('workshop_enrollment_id')->nullable();
            $table->string('type'); // registration | workshop_admission | student_admission
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending | paid | failed
            $table->string('method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['application_id']);
            $table->index(['user_id']);
            $table->index(['workshop_enrollment_id']);
            $table->index(['type']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'selected_subjects')) {
                $table->dropColumn('selected_subjects');
            }
            if (Schema::hasColumn('applications', 'registration_fee_total')) {
                $table->dropColumn('registration_fee_total');
            }
            if (Schema::hasColumn('applications', 'workshop_admission_paid_at')) {
                $table->dropColumn('workshop_admission_paid_at');
            }
            if (Schema::hasColumn('applications', 'student_admission_paid_at')) {
                $table->dropColumn('student_admission_paid_at');
            }
        });
    }
};
