<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseOption extends Model
{
    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
