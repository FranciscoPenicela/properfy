<?php

namespace Database\Factories;

use App\Enums\PropertyPurpose;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\District;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(PropertyType::cases());
        $purpose = fake()->randomElement(PropertyPurpose::cases());
        $district = District::inRandomOrder()->firstOrFail();
        $isHome = $type !== PropertyType::Commercial;

        return [
            'user_id' => User::factory(),
            'district_id' => $district->id,
            'title' => $type->label().' para '.Str::lower($purpose->label()).' em '.$district->name,
            'description' => 'Imóvel fictício, criado apenas para testes.',
            'type' => $type,
            'purpose' => $purpose,
            'price' => $purpose === PropertyPurpose::Sale
                ? fake()->numberBetween(15, 300) * 100_000
                : fake()->numberBetween(10, 150) * 1_000,
            'bedrooms' => $isHome ? fake()->numberBetween(1, 5) : null,
            'bathrooms' => $isHome ? fake()->numberBetween(1, 3) : null,
            'area_m2' => fake()->numberBetween(40, 400),
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => PropertyStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => PropertyStatus::Pending]);
    }
}