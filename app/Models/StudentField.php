<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentField extends Model
{
    protected $fillable = [
        'field_name',
        'field_type',
        'required',
        'active',
        'field_order'
    ];

    public function options()
    {
        return $this->hasMany(StudentFieldOption::class,'field_id');
    }

    public function values()
    {
        return $this->hasMany(StudentFieldValue::class,'field_id');
    }
}
