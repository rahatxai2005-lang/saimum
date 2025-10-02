<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_id', 'parent_id', 'label', 'name', 'type', 'required', 'position', 'options', 'validation'
    ];

    protected $casts = [
        'required' => 'boolean',
        'options' => 'array',
        'validation' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function children()
    {
        return $this->hasMany(FormField::class, 'parent_id')->orderBy('position');
    }
}
