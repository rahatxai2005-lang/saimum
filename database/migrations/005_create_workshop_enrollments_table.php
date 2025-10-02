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
        Schema::create('workshop_enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workshop_id');
            $table->unsignedBigInteger('user_id'); // Workshop Student
            $table->unsignedBigInteger('application_id');
            $table->date('enrolled_date');
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'partial', 'paid'])->default('pending');
            $table->json('payment_history')->nullable(); // Payment transaction records
            $table->integer('attendance_count')->default(0);
            $table->integer('total_classes')->default(0);
            $table->decimal('final_score', 5, 2)->nullable();
            $table->enum('final_result', ['pending', 'passed', 'failed'])->default('pending');
            $table->boolean('eligible_for_main_admission')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('workshop_id')->references('id')->on('workshops')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->unique(['workshop_id', 'user_id']);
            $table->index(['user_id', 'final_result']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshop_enrollments');
    }
};