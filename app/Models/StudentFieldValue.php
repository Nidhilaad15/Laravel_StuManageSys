<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFieldValue extends Model
{
    protected $fillable = [
        'student_id',
        'field_id',
        'value'
    ];

    public function field()
    {
        return $this->belongsTo(StudentField::class,'field_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class,'student_id');
    }
}
