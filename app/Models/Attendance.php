<?php

namespace App\Models;
use App\Models\Student;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
   protected $fillable = [
    'student_id',
    'date',
    'status'
];
public function student()
{
    return $this->belongsTo(\App\Models\Student::class);
}
}
