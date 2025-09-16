<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $fillable = [
        'roll',
        'name',
        'email',
        'password',
        'gender',
        
    ];
}
