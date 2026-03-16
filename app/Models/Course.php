<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
    'course_name',
    'course_code',
    'duration'
];
public function exams()
{
    return $this->hasMany(Exam::class);
}
public function students()
{
    return $this->hasMany(Student::class);
}
}
