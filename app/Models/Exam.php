<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
'exam_name',
'course_id',
'exam_date',
'total_marks'
];
public function course()
{
    return $this->belongsTo(Course::class);
}
public function questions()
{
    return $this->hasMany(Question::class);
}
}
