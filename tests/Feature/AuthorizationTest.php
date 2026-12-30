<?php

use App\Enums\UserRole;
use App\Models\Property;
use App\Models\User;
use Database\Seeders\LocationSeeder;
use Livewire\Livewire;

test('only admins can open the admin area', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('admin.dashboard'))->assertForbidden();

    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))
        ->get(route('admin.dashboard'))->assertOk();
});

test('suspended users are logged out', function () {
    $this->actingAs(User::factory()->create(['suspended_at' => now()]))
        ->get(route('dashboard'))->assertRedirect(route('login'));

    $this->assertGuest();
});

test('only the owner can update a property', function () {
    $this->seed(LocationSeeder::class);
    $owner = User::factory()->create();
    $property = Property::factory()->for($owner)->create();

    expect($owner->can('update', $property))->toBeTrue()
        ->and(User::factory()->create()->can('update', $property))->toBeFalse();
});

test('a user with properties cannot delete the account', function () {
    $this->seed(LocationSeeder::class);
    $owner = User::factory()->create();
    Property::factory()->for($owner)->create();

    $this->actingAs($owner);

    Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'password')
        ->call('deleteUser')
        ->assertHasErrors('password');

    expect($owner->fresh())->not->toBeNull();
});