<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'last_name',
        'dob',
        'email',
        'phone',
        'course_id',
        'mother_name',
        'father_name',
        'mother_occu',
        'father_occu',
        'address',
        'photo',
        'document'
    ];
    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
public function course()
{
    return $this->belongsTo(Course::class);
}
public function fieldValues()
{
    return $this->hasMany(StudentFieldValue::class);
}
}