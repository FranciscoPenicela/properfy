<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Rules\MozambicanPhone;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input): User
    {
        $input['phone'] = MozambicanPhone::normalize($input['phone'] ?? null);

        Validator::make($input, [
            ...$this->profileRules(),
            'phone' => ['required', new MozambicanPhone],
            'password' => $this->passwordRules(),
        ], attributes: ['phone' => 'telemóvel'])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'password' => $input['password'],
        ]);
    }
}