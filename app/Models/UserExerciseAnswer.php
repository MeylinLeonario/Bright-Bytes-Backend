<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserExerciseAnswer extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function selectedOption()
    {
        return $this->belongsTo(ExerciseOption::class, 'exercise_option_id');
    }
}
