<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_id',
        'workshop_enrollment_id',
        'type',
        'amount',
        'status',
        'method',
        'transaction_id',
        'meta',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const TYPE_REGISTRATION = 'registration';
    public const TYPE_WORKSHOP_ADMISSION = 'workshop_admission';
    public const TYPE_STUDENT_ADMISSION = 'student_admission';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(WorkshopEnrollment::class, 'workshop_enrollment_id');
    }
}
