<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleBasedAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_login_page_has_no_role_selector(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('name="role"', false);
        $response->assertDontSee('Select User');
    }

    public function test_each_role_redirects_automatically_to_its_own_dashboard(): void
    {
        $cases = [
            User::ROLE_STUDENT => 'student.dashboard',
            User::ROLE_TEACHER => 'teacher.dashboard',
            User::ROLE_PARENT => 'parent.dashboard',
            User::ROLE_ADMIN => 'admin.dashboard',
        ];

        foreach ($cases as $role => $expectedRoute) {
            $user = User::factory()->create([
                'role' => $role,
                'is_active' => true,
            ]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            $this->assertAuthenticatedAs($user);
            $response->assertRedirect(route($expectedRoute));

            $this->post('/logout');
            $this->assertGuest();
        }
    }

    public function test_client_supplied_role_is_ignored_during_login(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertAuthenticatedAs($student);
        $response->assertRedirect(route('student.dashboard'));
        $this->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_stale_intended_url_for_another_role_does_not_override_redirect(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Unauthenticated visit to admin dashboard stores url.intended
        $this->get('/admin/dashboard')->assertRedirect(route('login'));

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($student);
        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_invalid_credentials_return_login_error(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->from('/')->post('/login', [
            'email' => $user->email,
            'password' => 'invalid-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('email');
    }

    public function test_student_cannot_access_admin_teacher_or_parent_dashboards(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($student)->get('/teacher/dashboard')->assertStatus(403);
        $this->actingAs($student)->get('/parent/dashboard')->assertStatus(403);
        $this->actingAs($student)->get('/student/dashboard')->assertStatus(200);
    }

    public function test_teacher_cannot_access_parent_student_or_admin_dashboards(): void
    {
        $teacher = User::factory()->create(['role' => User::ROLE_TEACHER]);

        $this->actingAs($teacher)->get('/parent/dashboard')->assertStatus(403);
        $this->actingAs($teacher)->get('/student/dashboard')->assertStatus(403);
        $this->actingAs($teacher)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($teacher)->get('/teacher/dashboard')->assertStatus(200);
    }

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/student/dashboard')->assertRedirect(route('login'));
        $this->get('/teacher/dashboard')->assertRedirect(route('login'));
        $this->get('/parent/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_suspended_account_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'is_active' => false,
        ]);

        $response = $this->from('/')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('email');
    }

    public function test_mid_session_suspended_user_is_logged_out_on_protected_route(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->get('/teacher/dashboard');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_user_with_unknown_role_is_denied_on_login(): void
    {
        $user = User::factory()->create([
            'role' => 'super_hacker',
            'is_active' => true,
        ]);

        $response = $this->from('/')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('email');
    }

    public function test_user_with_unknown_role_is_denied_on_direct_dashboard_access(): void
    {
        $user = User::factory()->create([
            'role' => 'unknown_role',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $this->assertGuest();
        $response->assertStatus(403);
    }

    public function test_registration_ignores_spoofed_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Spoof Attempt',
            'email' => 'spoof@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_STUDENT, auth()->user()->role);
        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_json_request_from_unauthorized_role_returns_403_json(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student)
            ->getJson('/admin/dashboard')
            ->assertStatus(403)
            ->assertJson(['message' => 'You do not have permission to access this resource.']);
    }

    public function test_admin_cannot_edit_wrong_role_via_typed_route(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($admin)
            ->get("/admin/teachers/{$student->id}/edit")
            ->assertStatus(404);
    }
}
