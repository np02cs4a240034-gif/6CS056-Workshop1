<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('registers a new user with the user role and logs them in', function () {
    $response = $this->post('/register', [
        'name' => 'Workshop User',
        'email' => 'workshop@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'workshop@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
    expect(Hash::check('Password123', $user->password))->toBeTrue();
});

it('rejects duplicate or mismatched registration data', function () {
    User::factory()->create(['email' => 'used@example.com']);

    $this->post('/register', [
        'name' => '',
        'email' => 'used@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['name', 'email', 'password']);
});

it('authenticates valid credentials and rejects invalid credentials', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => Hash::make('Password123'),
    ]);

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'Password123',
    ])->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect(route('login'));
    $this->assertGuest();

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');
});

it('protects course and student routes from guests', function () {
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/courses/create')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
    $this->get('/students/create')->assertRedirect(route('login'));
});

it('shows only owned courses to a regular user and assigns ownership on create', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $owned = Course::create([
        'name' => 'Owned Course',
        'description' => 'Owner only',
        'duration' => 10,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);
    Course::create([
        'name' => 'Other Course',
        'description' => 'Other owner',
        'duration' => 10,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $other->id,
    ]);

    $this->actingAs($owner)
        ->post('/courses', [
            'name' => 'Created Course',
            'description' => 'Created by owner',
            'duration' => 12,
            'fee' => 250,
            'difficulty' => 'Medium',
            'is_active' => true,
            'user_id' => $other->id,
        ])
        ->assertRedirect(route('courses.index'));

    $created = Course::where('name', 'Created Course')->firstOrFail();
    expect($created->user_id)->toBe($owner->id);

    $this->actingAs($owner)
        ->get('/courses')
        ->assertOk()
        ->assertSee('Owned Course')
        ->assertSee('Created Course')
        ->assertDontSee('Other Course');

    expect($owned->user_id)->toBe($owner->id);
});

it('forbids regular users from another user course and allows admin access', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);

    $course = Course::create([
        'name' => 'Private Course',
        'description' => 'Private',
        'duration' => 8,
        'fee' => 80,
        'difficulty' => 'Hard',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);

    $this->actingAs($other)
        ->get("/courses/{$course->id}")
        ->assertForbidden();
    $this->actingAs($other)
        ->get("/courses/{$course->id}/edit")
        ->assertForbidden();

    $this->actingAs($admin)
        ->get("/courses/{$course->id}/edit")
        ->assertOk();
});
