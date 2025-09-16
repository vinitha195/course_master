<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class course_reg extends Model
{
    protected $fillable = [
        'roll',
        'name',
        'course_name',
        'rate',
        'total_session',
        'total_amount',
    ];

}
