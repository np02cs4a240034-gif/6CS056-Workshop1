<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns only matching courses owned by a regular user', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    Course::create([
        'name' => 'Laravel Foundations',
        'description' => 'Owned by this user',
        'duration' => 8,
        'fee' => 120,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);
    Course::create([
        'name' => 'Laravel Advanced',
        'description' => 'Owned by another user',
        'duration' => 10,
        'fee' => 180,
        'difficulty' => 'Medium',
        'is_active' => true,
        'user_id' => $otherUser->id,
    ]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Foundations');

    $this->getJson(route('courses.search', ['search' => '']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Foundations');
});

it('lets administrators search all courses and returns an empty result for no matches', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();

    Course::create([
        'name' => 'Laravel Foundations',
        'description' => 'Course description',
        'duration' => 8,
        'fee' => 120,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Foundations');

    $this->getJson(route('courses.search', ['search' => 'No matching course']))
        ->assertOk()
        ->assertExactJson([]);
});

it('renders the student page without embedding student records', function () {
    $student = Student::create([
        'name' => 'Page Loaded Student',
        'email' => 'page-loaded@example.test',
        'phone' => '555-0182',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('students.index'))
        ->assertSee('<tbody id="student-table-body"></tbody>', false)
        ->assertDontSee($student->name);
});

it('returns the requested student page with matching names emails or phone numbers', function () {
    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => sprintf('Student %02d', $number),
            'email' => sprintf('student%02d@example.test', $number),
            'phone' => sprintf('555-%04d', $number),
        ]);
    }

    $this->actingAs(User::factory()->create())
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('students.0.name', 'Student 11')
        ->assertJsonPath('students.1.name', 'Student 12');

    $this->getJson(route('students.data', ['search' => '555-0003']))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('students.0.name', 'Student 03');
});

it('returns an empty first page when no students match', function () {
    $this->actingAs(User::factory()->create())
        ->getJson(route('students.data', ['search' => 'missing']))
        ->assertOk()
        ->assertExactJson([
            'students' => [],
            'current_page' => 1,
            'last_page' => 1,
        ]);
});

it('deletes a student and redirects back to the directory', function () {
    $student = Student::create([
        'name' => 'Student To Delete',
        'email' => 'delete-me@example.test',
        'phone' => '555-0123',
    ]);

    $this->actingAs(User::factory()->create())
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

it('rejects unauthenticated requests to search endpoints', function () {
    $this->getJson(route('courses.search'))->assertUnauthorized();
    $this->getJson(route('students.data'))->assertUnauthorized();
});

it('redirects authenticated visitors away from login without looping', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('courses.index'));

    $this->followingRedirects()
        ->get(route('login'))
        ->assertOk()
        ->assertSee('Course directory');
});
