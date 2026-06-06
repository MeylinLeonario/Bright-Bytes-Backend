<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function options()
    {
        return $this->hasMany(ExerciseOption::class);
    }

    public function answers()
    {
        return $this->hasMany(UserExerciseAnswer::class);
    }
}
