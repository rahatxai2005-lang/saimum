<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'department_id',
        'start_date',
        'end_date',
        'duration_months',
        'max_students',
        'enrolled_count',
        'fee_amount',
        'status',
        'schedule',
        'instructor',
        'requirements'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'schedule' => 'array',
        'fee_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Workshop status constants
     */
    const STATUS_UPCOMING = 'upcoming';
    const STATUS_ONGOING = 'ongoing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all available statuses
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_UPCOMING => 'আসন্ন',
            self::STATUS_ONGOING => 'চলমান',
            self::STATUS_COMPLETED => 'সমাপ্ত',
            self::STATUS_CANCELLED => 'বাতিল',
        ];
    }

    /**
     * Get department this workshop belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get workshop enrollments
     */
    public function enrollments()
    {
        return $this->hasMany(WorkshopEnrollment::class);
    }

    /**
     * Get batches for this workshop
     */
    public function batches()
    {
        return $this->hasMany(WorkshopBatch::class);
    }

    /**
     * Get enrolled students
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'workshop_enrollments')
            ->withPivot('enrollment_date', 'payment_status', 'attendance_count', 'final_result')
            ->withTimestamps();
    }

    /**
     * Check if workshop is upcoming
     */
    public function isUpcoming()
    {
        return $this->status === self::STATUS_UPCOMING;
    }

    /**
     * Check if workshop is ongoing
     */
    public function isOngoing()
    {
        return $this->status === self::STATUS_ONGOING;
    }

    /**
     * Check if workshop is completed
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if workshop has available slots
     */
    public function hasAvailableSlots()
    {
        return $this->enrolled_count < $this->max_students;
    }

    /**
     * Get available slots count
     */
    public function getAvailableSlots()
    {
        return $this->max_students - $this->enrolled_count;
    }

    /**
     * Enroll student in workshop
     */
    public function enrollStudent($userId, $applicationNumber = null)
    {
        if (!$this->hasAvailableSlots()) {
            return false;
        }

        WorkshopEnrollment::create([
            'user_id' => $userId,
            'workshop_id' => $this->id,
            'application_number' => $applicationNumber,
            'enrollment_date' => now(),
            'payment_status' => 'pending',
        ]);

        $this->increment('enrolled_count');
        return true;
    }

    /**
     * Start workshop
     */
    public function start()
    {
        $this->update([
            'status' => self::STATUS_ONGOING,
        ]);
    }

    /**
     * Complete workshop
     */
    public function complete()
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
        ]);
    }

    /**
     * Cancel workshop
     */
    public function cancel()
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
        ]);
    }

    /**
     * Scope for upcoming workshops
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', self::STATUS_UPCOMING);
    }

    /**
     * Scope for ongoing workshops
     */
    public function scopeOngoing($query)
    {
        return $query->where('status', self::STATUS_ONGOING);
    }

    /**
     * Scope for completed workshops
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope for workshops by department
     */
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
}