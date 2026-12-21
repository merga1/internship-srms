<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Student
        \App\Models\User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@srms.com',
            'role' => 'student',
            'password' => bcrypt('password'),
        ]);

        // Teacher
        \App\Models\User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@srms.com',
            'role' => 'teacher',
            'password' => bcrypt('password'),
        ]);

        // Parent
        \App\Models\User::factory()->create([
            'name' => 'Parent User',
            'email' => 'parent@srms.com',
            'role' => 'parent',
            'password' => bcrypt('password'),
        ]);

        // Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@srms.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);
        
        // Create Sample Subject and Exam
        $subject = \App\Models\Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH101',
            'grade_level' => 'Grade 10',
        ]);
        \App\Models\Exam::create(['subject_id' => $subject->id, 'name' => 'Midterm', 'date' => now()->addDays(7)]);
    }
}
