<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('normal users can only view and search their own courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    $ownCourse = $user->courses()->create([
        'name' => 'Own Course',
        'description' => 'Owned by the normal user.',
        'duration' => '4 weeks',
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $adminCourse = $admin->courses()->create([
        'name' => 'Admin Course',
        'description' => 'Owned by the admin.',
        'duration' => '6 weeks',
        'fee' => 200,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Own Course')
        ->assertDontSee('Admin Course');

    $this->actingAs($user)
        ->get(route('courses.show', $ownCourse))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('courses.show', $adminCourse))
        ->assertForbidden();

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Course']))
        ->assertOk()
        ->assertJsonFragment([
            'name' => 'Own Course',
            'can_manage' => true,
        ])
        ->assertJsonMissing(['name' => 'Admin Course']);
});

test('normal users can create and manage only their own courses', function () {
    $user = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $courseData = [
        'name' => 'New Course',
        'description' => 'Course description.',
        'duration' => 4,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ];

    $this->actingAs($user)
        ->get(route('courses.create'))
        ->assertOk();

    $this->actingAs($user)
        ->post(route('courses.store'), $courseData)
        ->assertRedirect(route('courses.index'));

    $ownCourse = $user->courses()->where('name', 'New Course')->firstOrFail();

    $this->actingAs($user)
        ->get(route('courses.edit', $ownCourse))
        ->assertOk();

    $adminCourse = $admin->courses()->create([
        'name' => 'Admin Course',
        'description' => 'Owned by the admin.',
        'duration' => '6 weeks',
        'fee' => 200,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('courses.edit', $adminCourse))
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('courses.destroy', $adminCourse))
        ->assertForbidden();
});

test('admins can search and manage all courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    $adminCourse = $admin->courses()->create([
        'name' => 'Admin Course',
        'description' => 'Owned by the admin.',
        'duration' => '6 weeks',
        'fee' => 200,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $userCourse = $user->courses()->create([
        'name' => 'User Course',
        'description' => 'Owned by a normal user.',
        'duration' => '4 weeks',
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Course']))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Admin Course'])
        ->assertJsonFragment(['name' => 'User Course']);

    $this->actingAs($admin)
        ->get(route('courses.edit', $userCourse))
        ->assertOk();

    $this->actingAs($admin)
        ->delete(route('courses.destroy', $userCourse))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $userCourse->id]);
    $this->assertDatabaseHas('courses', ['id' => $adminCourse->id]);
});
