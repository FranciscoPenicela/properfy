<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $this->get(route('register'))->assertOk();
});

test('new users register as advertisers', function () {
    $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'phone' => '+258 84 123 4567',
        'role' => 'admin',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors();

    $user = User::firstWhere('email', 'test@example.com');

    expect($user->phone)->toBe('841234567')
        ->and($user->role)->toBe(UserRole::Advertiser);

    $this->assertAuthenticated();
});