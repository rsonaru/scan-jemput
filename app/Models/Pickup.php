<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pickup extends Model
{
    protected $table = 'pickup';

    protected $fillable = ['user_id', 'student_id'];
}
