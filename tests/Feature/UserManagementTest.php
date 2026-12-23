<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('superAdmin', 'web');
    Role::findOrCreate('manager', 'web');
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('gudang', 'web');
});

it('allows a super admin to create a staff account and sends verification email', function () {
    Notification::fake();

    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('superAdmin');

    $this->actingAs($superAdmin)
        ->post(route('superadmin.users.store'), [
            'name' => 'Staff Gudang',
            'email' => 'staff@example.test',
            'role' => 'gudang',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])
        ->assertRedirect(route('superadmin.users.index'));

    $createdUser = User::query()->where('email', 'staff@example.test')->firstOrFail();

    expect($createdUser->hasRole('gudang'))->toBeTrue()
        ->and($createdUser->email_verified_at)->toBeNull();

    Notification::assertSentTo($createdUser, VerifyEmail::class);
});

it('does not allow a manager to access user management', function () {
    $manager = User::factory()->create();
    $manager->assignRole('manager');

    $this->actingAs($manager)
        ->get(route('superadmin.users.index'))
        ->assertForbidden();
});

it('does not allow creating another super admin from the user form', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('superAdmin');

    $this->actingAs($superAdmin)
        ->post(route('superadmin.users.store'), [
            'name' => 'Second Super Admin',
            'email' => 'second-admin@example.test',
            'role' => 'superAdmin',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])
        ->assertSessionHasErrors('role');

    $this->assertDatabaseMissing('users', ['email' => 'second-admin@example.test']);
});
