<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Level::create([
            'name' => 'A1',
            'description' => 'Beginner level'
        ]);

        Level::create([
            'name' => 'A2',
            'description' => 'Elementary level'
        ]);

        Level::create([
            'name' => 'B1',
            'description' => 'Intermediate level'
        ]);
    }
}
