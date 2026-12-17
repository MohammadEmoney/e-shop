<?php

use App\Livewire\Admin\Users\Form;
use App\Livewire\Admin\Users\Index;
use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed([
        AdminSeeder::class,
        RolesAndPermissionsSeeder::class,
    ]);
});

it('allows a super-admin to view the users list', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    $this->actingAs($superAdmin, 'admin')
        ->get(route('admin.users'))
        ->assertOk();
});

it('lets a viewer view the users list but not manage users', function () {
    $viewer = Admin::query()->create([
        'username' => 'viewer',
        'name' => 'Viewer',
        'password' => 'password',
    ]);
    $viewer->syncRoles(['viewer']);

    $this->actingAs($viewer, 'admin')
        ->get(route('admin.users'))
        ->assertOk();

    $this->actingAs($viewer, 'admin')
        ->get(route('admin.users.create'))
        ->assertForbidden();
});

it('lets a super-admin create a user via the form', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('name', 'مشتری جدید')
        ->set('phone', '09121112222')
        ->set('email', 'customer@example.com')
        ->call('save')
        ->assertHasNoErrors();

    $user = User::query()->where('phone', '09121112222')->first();
    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('مشتری جدید')
        ->and($user->email)->toBe('customer@example.com');
});

it('lets a super-admin update an existing user via the form', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $user = User::factory()->create(['name' => 'قبلی']);

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class, ['user' => $user])
        ->set('name', 'تغییر یافته')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->name)->toBe('تغییر یافته');
});

it('validates the phone field as required', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('name', 'مشتری')
        ->set('phone', '')
        ->call('save')
        ->assertHasErrors('phone');

    expect(User::query()->count())->toBe(0);
});

it('rejects a duplicate phone number', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    User::factory()->create(['phone' => '09121112222']);

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('phone', '09121112222')
        ->call('save')
        ->assertHasErrors('phone');
});

it('lets a super-admin delete a user', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $user = User::factory()->create();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Index::class)
        ->call('delete', $user->id)
        ->assertHasNoErrors();

    expect(User::query()->find($user->id))->toBeNull();
});

it('forbids a manager from deleting a user via the index', function () {
    $manager = Admin::query()->create([
        'username' => 'manager',
        'name' => 'Manager',
        'password' => 'password',
    ]);
    $manager->syncRoles(['manager']);
    $user = User::factory()->create();

    Livewire::actingAs($manager, 'admin')
        ->test(Index::class)
        ->call('delete', $user->id)
        ->assertForbidden();

    expect(User::query()->find($user->id))->not->toBeNull();
});
