<?php

use App\Models\Classroom;
use App\Models\Device;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the dashboard renders real statistics for an administrator', function () {
    $admin = User::factory()->admin()->create();
    $classroom = Classroom::factory()->create();

    Device::factory()->count(2)->for($classroom)->create();
    Device::factory()->for($classroom)->offline()->create();
    Device::factory()->for($classroom)->pending()->create();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Dashboard')
            ->where('stats.totalComputers', 3)
            ->where('stats.onlineComputers', 2)
            ->where('stats.offlineComputers', 1)
            ->where('stats.pendingDevices', 1)
            ->where('stats.totalClassrooms', 1)
            ->has('devices', 3)
            ->has('classrooms', 1)
            ->where('classrooms.0.onlineCount', 2)
            ->where('classrooms.0.deviceCount', 3)
        );
});

test('teachers only see devices from classrooms they belong to', function () {
    $teacher = User::factory()->teacher()->create();
    $ownClassroom = Classroom::factory()->create();
    $otherClassroom = Classroom::factory()->create();

    $teacher->classrooms()->attach($ownClassroom, ['role' => 'owner']);

    Device::factory()->for($ownClassroom)->create();
    Device::factory()->count(3)->for($otherClassroom)->create();

    $this->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.totalComputers', 1)
            ->where('stats.totalClassrooms', 1)
            ->has('devices', 1)
            ->has('classrooms', 1)
        );
});
