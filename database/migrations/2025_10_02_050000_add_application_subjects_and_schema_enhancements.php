<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Pivot: application_subjects (per-subject selection with fee & status)
        if (!Schema::hasTable('application_subjects')) {
            Schema::create('application_subjects', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('application_id');
                $table->unsignedBigInteger('subject_id');
                $table->decimal('fee_amount', 10, 2)->default(0);
                $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->unique(['application_id', 'subject_id']);
                $table->index(['status']);

                $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
                $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            });
        }

        // 2) Applications: registration fee deadline
        if (Schema::hasTable('applications') && !Schema::hasColumn('applications', 'registration_fee_due_at')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->timestamp('registration_fee_due_at')->nullable()->after('registration_fee_total');
            });
        }

        // 3) Workshop enrollments: batch assignment
        if (Schema::hasTable('workshop_enrollments') && !Schema::hasColumn('workshop_enrollments', 'batch_id')) {
            Schema::table('workshop_enrollments', function (Blueprint $table) {
                $table->unsignedBigInteger('batch_id')->nullable()->after('workshop_id');
                $table->index('batch_id');
            });

            // Add FK in a separate call to ensure column exists
            Schema::table('workshop_enrollments', function (Blueprint $table) {
                $table->foreign('batch_id')->references('id')->on('workshop_batches')->onDelete('set null');
            });
        }

        // 4) Payments: link to application_subjects for per-subject registration fees
        if (Schema::hasTable('payments') && !Schema::hasColumn('payments', 'application_subject_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->unsignedBigInteger('application_subject_id')->nullable()->after('application_id');
                $table->index(['application_subject_id']);
            });

            Schema::table('payments', function (Blueprint $table) {
                $table->foreign('application_subject_id')->references('id')->on('application_subjects')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        // Payments: drop FK and column
        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'application_subject_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropForeign(['application_subject_id']);
                $table->dropIndex(['application_subject_id']);
                $table->dropColumn('application_subject_id');
            });
        }

        // Workshop enrollments: drop batch FK and column
        if (Schema::hasTable('workshop_enrollments') && Schema::hasColumn('workshop_enrollments', 'batch_id')) {
            Schema::table('workshop_enrollments', function (Blueprint $table) {
                $table->dropForeign(['batch_id']);
                $table->dropIndex(['batch_id']);
                $table->dropColumn('batch_id');
            });
        }

        // Applications: drop registration fee deadline
        if (Schema::hasTable('applications') && Schema::hasColumn('applications', 'registration_fee_due_at')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('registration_fee_due_at');
            });
        }

        // Application subjects pivot
        if (Schema::hasTable('application_subjects')) {
            Schema::dropIfExists('application_subjects');
        }
    }
};
