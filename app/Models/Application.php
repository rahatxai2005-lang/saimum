<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_number',
        'name',
        'name_en',
        'father_name',
        'mother_name',
        'phone',
        'email',
        'date_of_birth',
        'gender',
        'present_address',
        'permanent_address',
        'nid_number',
        'birth_certificate_number',
        'educational_qualification',
        'institution',
        'preferred_department_id',
        'preferred_course',
        'previous_experience',
        'why_join',
        'status',
        'documents',
        'interview_date',
        'interview_time',
        'interview_venue',
        'interview_notes',
        'interview_score',
        'rejection_reason',
        'enrollment_link_token',
        'enrollment_link_expires_at',
        'enrolled',
        'enrolled_at',
        'reviewed_by',
        'reviewed_at',
        // extended workflow
        'selected_subjects',
        'registration_fee_total',
        'workshop_admission_paid_at',
        'student_admission_paid_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'interview_date' => 'date',
    'interview_time' => 'string',
        'documents' => 'array',
        'enrollment_link_expires_at' => 'datetime',
        'enrolled_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'enrolled' => 'boolean',
        'selected_subjects' => 'array',
        'registration_fee_total' => 'decimal:2',
        'workshop_admission_paid_at' => 'datetime',
        'student_admission_paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be encrypted.
     *
     * @var array
     */
    protected $encryptable = [
        'phone',
        'email',
        'present_address',
        'permanent_address',
        'nid_number',
        'birth_certificate_number',
    ];

    /**
     * Override the getAttribute method to decrypt sensitive data
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (in_array($key, $this->encryptable) && !is_null($value)) {
            try {
                return decrypt($value);
            } catch (DecryptException $e) {
                return $value;
            }
        }

        return $value;
    }

    /**
     * Override the setAttribute method to encrypt sensitive data
     */
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->encryptable) && !is_null($value)) {
            $value = encrypt($value);
        }

        return parent::setAttribute($key, $value);
    }

    /**
     * Application status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_REVIEWED = 'reviewed';
    const STATUS_INTERVIEW_SCHEDULED = 'interview_scheduled';
    const STATUS_SELECTED = 'selected'; // passed viva
    const STATUS_NOT_SELECTED = 'not_selected'; // failed viva
    const STATUS_ENROLLED_WORKSHOP = 'workshop'; // paid workshop admission fee
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_ENROLLED = 'enrolled';

    /**
     * Get all available statuses
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'অপেক্ষমান',
            self::STATUS_REVIEWED => 'পর্যালোচনা সম্পন্ন',
            self::STATUS_INTERVIEW_SCHEDULED => 'সাক্ষাৎকার নির্ধারিত',
            self::STATUS_SELECTED => 'উত্তীর্ণ (ভাইভা)',
            self::STATUS_NOT_SELECTED => 'অনুত্তীর্ণ (ভাইভা)',
            self::STATUS_ENROLLED_WORKSHOP => 'ওয়ার্কশপ শিক্ষার্থী',
            self::STATUS_ACCEPTED => 'গৃহীত',
            self::STATUS_REJECTED => 'প্রত্যাখ্যাত',
            self::STATUS_ENROLLED => 'তালিকাভুক্ত',
        ];
    }

    /**
     * Get department this application belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'preferred_department_id');
    }

    /**
     * Get user if enrolled
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'application_number', 'application_number');
    }

    /**
     * Get workshop enrollment if enrolled
     */
    public function workshopEnrollment()
    {
        return $this->hasOne(WorkshopEnrollment::class, 'application_number', 'application_number');
    }

    /**
     * Check if application is pending
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if application is accepted
     */
    public function isAccepted()
    {
        return in_array($this->status, [self::STATUS_ACCEPTED, self::STATUS_SELECTED, self::STATUS_ENROLLED_WORKSHOP, self::STATUS_ENROLLED], true);
    }

    /**
     * Check if application is enrolled
     */
    public function isEnrolled()
    {
        return $this->status === self::STATUS_ENROLLED;
    }

    /**
     * Schedule interview
     */
    public function scheduleInterview($date, $time)
    {
        $this->update([
            'interview_date' => $date,
            'interview_time' => $time,
            'status' => self::STATUS_INTERVIEW_SCHEDULED,
        ]);
        
        // Clear cache when updating
        Cache::forget('application_' . $this->id);
    }

    /**
     * Accept application
     */
    public function accept($enrolledIn = null)
    {
        $this->update([
            'status' => self::STATUS_ACCEPTED,
            'interview_result' => 'accepted',
            'enrolled_in' => $enrolledIn,
        ]);
        
        // Clear cache when updating
        Cache::forget('application_' . $this->id);
    }

    /**
     * Reject application
     */
    public function reject($reason = null)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'interview_result' => 'rejected',
            'notes' => $reason,
        ]);
        
        // Clear cache when updating
        Cache::forget('application_' . $this->id);
    }

    /**
     * Enroll application
     */
    public function enroll()
    {
        $this->update([
            'status' => self::STATUS_ENROLLED,
        ]);
        
        // Clear cache when updating
        Cache::forget('application_' . $this->id);
    }

    /** Mark as selected (passed viva) */
    public function markSelected(?string $notes = null): void
    {
        $this->update([
            'status' => self::STATUS_SELECTED,
            'interview_notes' => $notes,
        ]);
        Cache::forget('application_' . $this->id);
    }

    /** Mark as not selected (failed viva) */
    public function markNotSelected(?string $reason = null): void
    {
        $this->update([
            'status' => self::STATUS_NOT_SELECTED,
            'rejection_reason' => $reason,
        ]);
        Cache::forget('application_' . $this->id);
    }

    /** After payment of workshop admission fee */
    public function markWorkshopAdmissionPaid(): void
    {
        $this->update([
            'workshop_admission_paid_at' => now(),
            'status' => self::STATUS_ENROLLED_WORKSHOP,
        ]);
        Cache::forget('application_' . $this->id);
    }

    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for accepted applications
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', self::STATUS_ACCEPTED);
    }

    /**
     * Scope for enrolled applications
     */
    public function scopeEnrolled($query)
    {
        return $query->where('status', self::STATUS_ENROLLED);
    }

    /**
     * Scope for applications by department
     */
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('preferred_department_id', $departmentId);
    }
    
    /**
     * Override find method to use cache
     */
    public static function find($id)
    {
        return Cache::remember('application_' . $id, 3600, function () use ($id) {
            return parent::find($id);
        });
    }
}