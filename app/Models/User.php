<?php

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $role
 * @property string|null $application_number
 * @property string|null $status
 * @property int|null $department_id
 * @property array|null $permissions
 * @property \Illuminate\Support\Carbon|null $last_login_at
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'application_number',
        'status',
        'department_id',
        'permissions',
        'avatar',
        'last_login_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * User roles constants
     */
    const ROLE_APPLICANT = 'applicant';
    const ROLE_WORKSHOP_STUDENT = 'workshop_student';
    const ROLE_STUDENT = 'student';
    const ROLE_DEPARTMENT_EDITOR = 'department_editor';
    const ROLE_DEPARTMENT_HEAD = 'department_head';
    const ROLE_CENTRAL_EDITOR = 'central_editor';
    const ROLE_DIRECTOR = 'director';
    const ROLE_SUPER_ADMIN = 'super_admin';

    /**
     * Get all available roles
     */
    public static function getRoles()
    {
        return [
            self::ROLE_APPLICANT => 'আবেদনকারী',
            self::ROLE_WORKSHOP_STUDENT => 'ওয়ার্কশপ শিক্ষার্থী',
            self::ROLE_STUDENT => 'শিক্ষার্থী',
            self::ROLE_DEPARTMENT_EDITOR => 'বিভাগীয় এডিটর',
            self::ROLE_DEPARTMENT_HEAD => 'বিভাগীয় প্রধান',
            self::ROLE_CENTRAL_EDITOR => 'কেন্দ্রীয় এডিটর',
            self::ROLE_DIRECTOR => 'পরিচালক',
            self::ROLE_SUPER_ADMIN => 'সুপার অ্যাডমিন',
        ];
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole(array $roles)
    {
        return in_array($this->role, $roles);
    }

    /**
     * Check if user can access admin panel
     */
    public function canAccessAdmin()
    {
        return $this->hasAnyRole([
            self::ROLE_DEPARTMENT_EDITOR,
            self::ROLE_DEPARTMENT_HEAD,
            self::ROLE_CENTRAL_EDITOR,
            self::ROLE_DIRECTOR,
            self::ROLE_SUPER_ADMIN,
        ]);
    }

    /**
     * Get user's department
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Get user's application
     */
    public function application()
    {
        return $this->hasOne(Application::class, 'application_number', 'application_number');
    }

    /**
     * Get workshop enrollments
     */
    public function workshopEnrollments()
    {
        return $this->hasMany(WorkshopEnrollment::class);
    }

    /**
     * Get current workshop enrollment
     */
    public function currentWorkshop()
    {
        return $this->workshopEnrollments()
            ->whereHas('workshop', function($query) {
                $query->where('status', 'ongoing');
            })
            ->first();
    }

    /**
     * Generate unique application number
     */
    public static function generateApplicationNumber()
    {
        $prefix = config('sri.prefix', 'SRI-');
        $min = (int) config('sri.number_min', 1000);
        $max = (int) config('sri.number_max', 9999);
        if ($min < 0) { $min = 0; }
        if ($max < $min) { $max = $min; }

        // Attempt with reasonable retries to avoid collisions
        $tries = 0; $number = null;
        do {
            $tries++;
            $n = rand($min, $max);
            // Zero-pad to the width of the max bound (e.g., 9999 => 4 digits)
            $width = max(4, strlen((string)$max));
            $candidate = $prefix . str_pad((string)$n, $width, '0', STR_PAD_LEFT);
            $existsInUsers = self::where('application_number', $candidate)->exists();
            $existsInApps = class_exists(\App\Models\Application::class)
                ? \App\Models\Application::where('application_number', $candidate)->exists()
                : false;
            if (!$existsInUsers && !$existsInApps) {
                $number = $candidate;
                break;
            }
        } while ($tries < 10);

        // If we failed after retries, fall back to time-based suffix to guarantee uniqueness
        if (!$number) {
            $number = $prefix . strtoupper(dechex(time())) . '-' . rand(10, 99);
        }

        return $number;
    }

    /**
     * Get user's dashboard route based on role
     */
    public function getDashboardRoute()
    {
        switch ($this->role) {
            case self::ROLE_WORKSHOP_STUDENT:
                return 'workshop-student.dashboard';
            case self::ROLE_STUDENT:
                return 'student.dashboard';
            case self::ROLE_DEPARTMENT_EDITOR:
                return 'department-editor.dashboard';
            case self::ROLE_DEPARTMENT_HEAD:
                return 'department-head.dashboard';
            case self::ROLE_CENTRAL_EDITOR:
                return 'central-editor.dashboard';
            case self::ROLE_DIRECTOR:
                return 'director.dashboard';
            case self::ROLE_SUPER_ADMIN:
                return 'super-admin.dashboard';
            default:
                return 'home';
        }
    }
}