<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workshop_id',
        'application_number',
        'enrollment_date',
        'payment_status',
        'monthly_fee',
        'total_paid',
        'attendance_count',
        'total_classes',
        'final_exam_score',
        'final_result',
        'certificate_issued'
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'monthly_fee' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'final_exam_score' => 'decimal:2',
        'certificate_issued' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Payment status constants
     */
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PARTIAL = 'partial';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_OVERDUE = 'overdue';

    /**
     * Final result constants
     */
    const RESULT_PASS = 'pass';
    const RESULT_FAIL = 'fail';
    const RESULT_INCOMPLETE = 'incomplete';

    /**
     * Get all payment statuses
     */
    public static function getPaymentStatuses()
    {
        return [
            self::PAYMENT_PENDING => 'অপেক্ষমান',
            self::PAYMENT_PARTIAL => 'আংশিক পরিশোধিত',
            self::PAYMENT_PAID => 'সম্পূর্ণ পরিশোধিত',
            self::PAYMENT_OVERDUE => 'বকেয়া',
        ];
    }

    /**
     * Get all final results
     */
    public static function getFinalResults()
    {
        return [
            self::RESULT_PASS => 'উত্তীর্ণ',
            self::RESULT_FAIL => 'অনুত্তীর্ণ',
            self::RESULT_INCOMPLETE => 'অসম্পূর্ণ',
        ];
    }

    /**
     * Get enrolled user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get workshop
     */
    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    /**
     * Get related application
     */
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_number', 'application_number');
    }

    /**
     * Check if payment is complete
     */
    public function isPaymentComplete()
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    /**
     * Check if payment is overdue
     */
    public function isPaymentOverdue()
    {
        return $this->payment_status === self::PAYMENT_OVERDUE;
    }

    /**
     * Check if student has passed
     */
    public function hasPassed()
    {
        return $this->final_result === self::RESULT_PASS;
    }

    /**
     * Calculate attendance percentage
     */
    public function getAttendancePercentage()
    {
        if ($this->total_classes == 0) {
            return 0;
        }
        
        return round(($this->attendance_count / $this->total_classes) * 100, 2);
    }

    /**
     * Record attendance
     */
    public function recordAttendance()
    {
        $this->increment('attendance_count');
    }

    /**
     * Add payment
     */
    public function addPayment($amount)
    {
        $this->increment('total_paid', $amount);
        
        // Update payment status based on total amount
        if ($this->total_paid >= ($this->monthly_fee * 3)) {
            $this->update(['payment_status' => self::PAYMENT_PAID]);
        } elseif ($this->total_paid > 0) {
            $this->update(['payment_status' => self::PAYMENT_PARTIAL]);
        }
    }

    /**
     * Set final exam result
     */
    public function setFinalResult($score, $result)
    {
        $this->update([
            'final_exam_score' => $score,
            'final_result' => $result,
        ]);
    }

    /**
     * Issue certificate
     */
    public function issueCertificate()
    {
        $this->update(['certificate_issued' => true]);
    }

    /**
     * Scope for paid enrollments
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_PAID);
    }

    /**
     * Scope for overdue payments
     */
    public function scopeOverdue($query)
    {
        return $query->where('payment_status', self::PAYMENT_OVERDUE);
    }

    /**
     * Scope for passed students
     */
    public function scopePassed($query)
    {
        return $query->where('final_result', self::RESULT_PASS);
    }

    /**
     * Scope for current workshop
     */
    public function scopeCurrentWorkshop($query)
    {
        return $query->whereHas('workshop', function($q) {
            $q->where('status', Workshop::STATUS_ONGOING);
        });
    }
}