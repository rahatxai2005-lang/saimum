<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'name',
        'start_date',
        'end_date',
        'capacity',
        'enrolled_count',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_UPCOMING,
            self::STATUS_ONGOING,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ];
    }

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_UPCOMING, self::STATUS_ONGOING]);
    }
}
