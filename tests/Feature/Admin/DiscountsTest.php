<?php

use App\Livewire\Admin\Discounts\Form;
use App\Livewire\Admin\Discounts\Index;
use App\Models\Admin;
use App\Models\Discount;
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

it('allows a super-admin to view the discounts list', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    $this->actingAs($superAdmin, 'admin')
        ->get(route('admin.discounts'))
        ->assertOk();
});

it('lets a viewer view the discounts list but not manage them', function () {
    $viewer = Admin::query()->create([
        'username' => 'viewer',
        'name' => 'Viewer',
        'password' => 'password',
    ]);
    $viewer->syncRoles(['viewer']);

    $this->actingAs($viewer, 'admin')
        ->get(route('admin.discounts'))
        ->assertOk();

    $this->actingAs($viewer, 'admin')
        ->get(route('admin.discounts.create'))
        ->assertForbidden();
});

it('lets a super-admin create a percentage discount via the form', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'FIRST_PURCHASE')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '10')
        ->set('min_cart_price', '100000')
        ->set('max_cart_price', '5000000')
        ->set('usage_limit', '100')
        ->call('save')
        ->assertHasNoErrors();

    $discount = Discount::query()->where('code', 'FIRST_PURCHASE')->first();
    expect($discount)->not->toBeNull()
        ->and($discount->type)->toBe(Discount::TYPE_PERCENTAGE)
        ->and($discount->value)->toBe(10)
        ->and($discount->min_cart_price)->toBe(100000)
        ->and($discount->max_cart_price)->toBe(5000000)
        ->and($discount->usage_limit)->toBe(100)
        ->and($discount->is_active)->toBeTrue();
});

it('lets a super-admin create a fixed amount discount', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'WELCOME50')
        ->set('type', Discount::TYPE_FIXED)
        ->set('value', '50000')
        ->call('save')
        ->assertHasNoErrors();

    $discount = Discount::query()->where('code', 'WELCOME50')->first();
    expect($discount)->not->toBeNull()
        ->and($discount->type)->toBe(Discount::TYPE_FIXED)
        ->and($discount->value)->toBe(50000);
});

it('lets a super-admin update an existing discount via the form', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $discount = Discount::factory()->create(['code' => 'OLD_CODE', 'value' => 5]);

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class, ['discount' => $discount])
        ->set('code', 'NEW_CODE')
        ->set('value', '20')
        ->call('save')
        ->assertHasNoErrors();

    expect($discount->fresh()->code)->toBe('NEW_CODE')
        ->and($discount->fresh()->value)->toBe(20);
});

it('validates the code field as required', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '10')
        ->set('code', '')
        ->call('save')
        ->assertHasErrors('code');

    expect(Discount::query()->count())->toBe(0);
});

it('rejects a duplicate discount code', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    Discount::factory()->create(['code' => 'FIRST_PURCHASE']);

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'FIRST_PURCHASE')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '10')
        ->call('save')
        ->assertHasErrors('code');
});

it('rejects a non-positive discount value', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'NEGATIVE')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '0')
        ->call('save')
        ->assertHasErrors('value');
});

it('rejects a percentage discount above 100', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'TOO_BIG')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '101')
        ->call('save')
        ->assertHasErrors('value');

    expect(Discount::query()->where('code', 'TOO_BIG')->count())->toBe(0);
});

it('rejects an expiry date that is in the past', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'EXPIRED')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '10')
        ->set('expires_at', '1399-01-01')
        ->call('save')
        ->assertHasErrors('expires_at');
});

it('rejects a minimum cart price that is not below the maximum', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'BAD_RANGE')
        ->set('type', Discount::TYPE_PERCENTAGE)
        ->set('value', '10')
        ->set('min_cart_price', '500000')
        ->set('max_cart_price', '100000')
        ->call('save')
        ->assertHasErrors('min_cart_price');
});

it('restricts a discount to a single user when one is selected', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $customer = User::factory()->create();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Form::class)
        ->set('code', 'VIP_ONLY')
        ->set('type', Discount::TYPE_FIXED)
        ->set('value', '20000')
        ->set('user_id', $customer->id)
        ->call('save')
        ->assertHasNoErrors();

    $discount = Discount::query()->where('code', 'VIP_ONLY')->first();
    expect($discount)->not->toBeNull()
        ->and($discount->user_id)->toBe($customer->id);
});

it('lets a super-admin toggle a discount active status', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $discount = Discount::factory()->create(['is_active' => true]);

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Index::class)
        ->call('toggleActive', $discount->id)
        ->assertHasNoErrors();

    expect($discount->fresh()->is_active)->toBeFalse();
});

it('lets a super-admin delete a discount', function () {
    $superAdmin = Admin::query()->where('username', 'admin')->first();
    $discount = Discount::factory()->create();

    Livewire::actingAs($superAdmin, 'admin')
        ->test(Index::class)
        ->call('delete', $discount->id)
        ->assertHasNoErrors();

    expect(Discount::query()->find($discount->id))->toBeNull();
});

it('forbids a manager from deleting a discount via the index', function () {
    $manager = Admin::query()->create([
        'username' => 'manager',
        'name' => 'Manager',
        'password' => 'password',
    ]);
    $manager->syncRoles(['manager']);
    $discount = Discount::factory()->create();

    Livewire::actingAs($manager, 'admin')
        ->test(Index::class)
        ->call('delete', $discount->id)
        ->assertForbidden();

    expect(Discount::query()->find($discount->id))->not->toBeNull();
});
