<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\PricingModel;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\Suburb;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        $title = fake()->sentence(3);
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'city_id' => City::factory(),
            'suburb_id' => null,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description' => fake()->paragraphs(3, true),
            'pricing_model' => fake()->randomElement(PricingModel::cases()),
            'price' => fake()->randomFloat(2, 20, 500),
            'status' => ListingStatus::Draft,
            'rejection_reason' => null,
        ];
    }
}
