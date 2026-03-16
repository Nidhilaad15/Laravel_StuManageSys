<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
   protected $fillable = [
'name',
'last_name',
'dob',
'email',
'phone',
'subject',
'qualification',
'experience',
'address',
'photo',
'document'
];
}
