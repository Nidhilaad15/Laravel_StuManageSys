<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFieldOption extends Model
{
    protected $fillable = [
        'field_id',
        'option_value'
    ];

    public function field()
    {
        return $this->belongsTo(StudentField::class,'field_id');
    }
}
