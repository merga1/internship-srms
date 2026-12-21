<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_register_teacher_without_reference_info(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-101',
            'grade_level' => 'Grade 10',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.teachers.store'), [
            'name' => 'New Teacher',
            'email' => 'newteacher@example.com',
            'password' => 'StrongPass123!',
            'gender' => 'Female',
            'dob' => '1992-05-14',
            'place_of_birth' => 'Addis Ababa',
            'current_address' => 'Bole Road',
            'qualification' => 'B.Ed Mathematics',
            'has_experience' => 1,
            'experience_details' => '',
            'assigned_class' => '10A',
            'subject_id' => $subject->id,
            'phone' => '+251911000000',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'newteacher@example.com',
            'role' => User::ROLE_TEACHER,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_admin_can_register_student_and_auto_create_parent(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->post(route('admin.students.store'), [
            'name' => 'New Student',
            'email' => 'newstudent@example.com',
            'password' => 'StrongPass123!',
            'gender' => 'Male',
            'dob' => '2010-08-20',
            'grade_level' => 'Grade 10',
            'academic_year' => '2025-2026',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'grandfather_name' => 'Grandfather Name',
            'phone' => '+251911223344',
            'parent_email' => 'newparent@example.com',
            'parent_password' => 'ParentPass123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'newstudent@example.com',
            'role' => User::ROLE_STUDENT,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'newparent@example.com',
            'role' => User::ROLE_PARENT,
        ]);
    }
}
