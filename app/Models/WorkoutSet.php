<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutSet extends Model
{
    protected $table = 'workout_sets';

    protected $fillable = ['exercise', 'sets', 'load', 'main_lift', 'note'];

    protected $casts = ['load' => 'decimal:2', 'main_lift' => 'boolean'];
}
