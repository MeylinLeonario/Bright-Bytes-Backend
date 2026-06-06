<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Level;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $a1 = Level::where('name', 'A1')->first();

        Course::create([
            'level_id' => $a1->id,
            'title' => 'A1.1',
            'description' => 'First beginner course',
            'order' => 1
        ]);

        Course::create([
            'level_id' => $a1->id,
            'title' => 'A1.2',
            'description' => 'Second beginner course',
            'order' => 2
        ]);
    }
}
