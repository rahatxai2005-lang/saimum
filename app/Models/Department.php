<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'description',
        'color_code',
        'icon',
        'head_id',
        'is_active',
        'settings'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get department head
     */
    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    /**
     * Get all users in this department
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get department editors
     */
    public function editors()
    {
        return $this->users()->where('role', User::ROLE_DEPARTMENT_EDITOR);
    }

    /**
     * Get department students
     */
    public function students()
    {
        return $this->users()->where('role', User::ROLE_STUDENT);
    }

    /**
     * Get applications for this department
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'preferred_department_id');
    }

    /**
     * Get workshops for this department
     */
    public function workshops()
    {
        return $this->hasMany(Workshop::class);
    }

    /**
     * Check if department is active
     */
    public function isActive()
    {
        return $this->is_active;
    }

    /**
     * Get localized name
     */
    public function getLocalizedName($locale = 'bn')
    {
        return $locale === 'en' ? $this->name_en : $this->name;
    }

    /**
     * Scope for active departments
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered departments
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('id', 'asc'); // Using id instead of order_number
    }
}