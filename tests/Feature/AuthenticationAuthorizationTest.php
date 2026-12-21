<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_user_can_register_and_gets_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tutorial User',
            'email' => 'tutorial@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'tutorial@example.com',
            'role' => 'user',
        ]);
    }

    public function test_user_only_sees_owned_tasks(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownedTask = $owner->tasks()->create([
            'title' => 'Owned task',
            'status' => 'pending',
        ]);
        $otherTask = $other->tasks()->create([
            'title' => 'Other task',
            'status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Owned task')
            ->assertDontSee('Other task');

        $this->actingAs($owner)
            ->get("/tasks/{$otherTask->id}")
            ->assertForbidden();

        $this->actingAs($owner)
            ->get("/tasks/{$ownedTask->id}")
            ->assertOk();
    }

    public function test_admin_can_view_and_manage_all_tasks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();

        $task = $owner->tasks()->create([
            'title' => 'Admin managed task',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Admin managed task');

        $this->actingAs($admin)
            ->get("/tasks/{$task->id}/edit")
            ->assertOk();

        $this->actingAs($admin)
            ->put("/tasks/{$task->id}", [
                'title' => 'Updated by admin',
                'description' => null,
                'status' => 'completed',
                'due_date' => null,
            ])
            ->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated by admin',
        ]);
    }

    public function test_remember_me_sets_remember_token(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => '1',
        ])
            ->assertRedirect('/tasks');

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_database_seeder_creates_login_accounts_with_roles(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password', $admin->password));
    }
}
