<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    // Accessors to automatically JSON-decode if applicable
    public function getValueAttribute($val)
    {
        $v = $val;
        if (is_string($v)) {
            $trim = ltrim($v);
            if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
                try { return json_decode($v, true, 512, JSON_THROW_ON_ERROR); } catch (\Throwable $e) {}
            }
        }
        return $v;
    }

    public function setValueAttribute($val)
    {
        if (is_array($val) || is_object($val)) {
            $this->attributes['value'] = json_encode($val, JSON_UNESCAPED_UNICODE);
        } else {
            $this->attributes['value'] = $val;
        }
    }
}
