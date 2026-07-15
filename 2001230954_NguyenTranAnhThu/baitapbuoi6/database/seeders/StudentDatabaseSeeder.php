<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StudentDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StudentSeeder::class,
        ]);
    }
}