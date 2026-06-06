<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function sections()
    {
        return $this->hasMany(LessonSection::class);
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }

    public function progress()
    {
        return $this->hasMany(UserLessonProgress::class);
    }
}
