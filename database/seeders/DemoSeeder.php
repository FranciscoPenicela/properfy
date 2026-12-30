<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@properfy.test',
            'role' => UserRole::Admin,
        ]);

        $advertiser = User::factory()->create([
            'name' => 'Anunciante Demo',
            'email' => 'anunciante@properfy.test',
        ]);

        Property::factory(30)->for($advertiser)->published()->create();
        Property::factory(5)->for($advertiser)->pending()->create();
        Property::factory(3)->for($advertiser)->create();
    }
}