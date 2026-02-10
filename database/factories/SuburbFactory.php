<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Suburb;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SuburbFactory extends Factory
{
    protected $model = Suburb::class;

    public function definition(): array
    {
        $name = fake()->streetName();
        return [
            'city_id' => City::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
