<?php

namespace Database\Seeders;

use App\Enums\ListingStatus;
use App\Enums\PricingModel;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\City;
use App\Models\Enquiry;
use App\Models\Listing;
use App\Models\ModerationNote;
use App\Models\Suburb;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Administrator,
        ]);

        $provider1 = User::create([
            'name' => 'John Provider',
            'email' => 'provider@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Provider,
        ]);

        $provider2 = User::create([
            'name' => 'Jane Seller',
            'email' => 'provider2@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Provider,
        ]);

        // Categories
        $categories = collect([
            'Services', 'Jobs', 'For Sale', 'Community', 'Home & Garden', 'Cars'
        ])->map(fn ($name) => Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]));

        // Cities & Suburbs
        $sydney = City::create(['name' => 'Sydney', 'slug' => 'sydney']);
        $melbourne = City::create(['name' => 'Melbourne', 'slug' => 'melbourne']);
        $brisbane = City::create(['name' => 'Brisbane', 'slug' => 'brisbane']);

        $sydneySuburbs = collect(['Bondi', 'Surry Hills', 'Parramatta', 'Manly', 'Chatswood'])->map(
            fn ($n) => Suburb::create(['city_id' => $sydney->id, 'name' => $n, 'slug' => Str::slug($n)])
        );
        $melbourneSuburbs = collect(['CBD', 'Fitzroy', 'St Kilda'])->map(
            fn ($n) => Suburb::create(['city_id' => $melbourne->id, 'name' => $n, 'slug' => Str::slug($n)])
        );

        // Listings - various statuses
        $listings = [];

        $listings[] = Listing::create([
            'user_id' => $provider1->id,
            'category_id' => $categories->first()->id,
            'city_id' => $sydney->id,
            'suburb_id' => $sydneySuburbs->first()->id,
            'title' => 'Professional Plumbing Services',
            'slug' => 'professional-plumbing-services',
            'description' => 'Licensed plumber for residential and commercial. Emergency calls welcome. 24/7 service available.',
            'pricing_model' => PricingModel::Hourly,
            'price' => 85.00,
            'status' => ListingStatus::Approved,
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider1->id,
            'category_id' => $categories->first()->id,
            'city_id' => $sydney->id,
            'suburb_id' => $sydneySuburbs->values()->get(1)->id,
            'title' => 'Licensed Electrician',
            'slug' => 'licensed-electrician',
            'description' => 'All electrical work. Rewiring, repairs, safety switches.',
            'pricing_model' => PricingModel::Fixed,
            'price' => 150.00,
            'status' => ListingStatus::Approved,
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider1->id,
            'category_id' => $categories->values()->get(1)->id,
            'city_id' => $melbourne->id,
            'suburb_id' => $melbourneSuburbs->first()->id,
            'title' => 'Web Developer Wanted',
            'slug' => 'web-developer-wanted',
            'description' => 'Full-time Laravel developer position. Remote options available.',
            'pricing_model' => PricingModel::Fixed,
            'price' => 0,
            'status' => ListingStatus::PendingApproval,
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider1->id,
            'category_id' => $categories->values()->get(2)->id,
            'city_id' => $sydney->id,
            'suburb_id' => $sydneySuburbs->values()->get(2)->id,
            'title' => 'Office Chair for Sale',
            'slug' => 'office-chair-for-sale',
            'description' => 'Ergonomic office chair, barely used. Pick up only.',
            'pricing_model' => PricingModel::Fixed,
            'price' => 120.00,
            'status' => ListingStatus::Rejected,
            'rejection_reason' => 'Please add a clear photo of the item.',
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider1->id,
            'category_id' => $categories->first()->id,
            'city_id' => $brisbane->id,
            'suburb_id' => null,
            'title' => 'Cleaning Services',
            'slug' => 'cleaning-services',
            'description' => 'Professional home cleaning. Eco-friendly products used.',
            'pricing_model' => PricingModel::Hourly,
            'price' => 45.00,
            'status' => ListingStatus::Draft,
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider2->id,
            'category_id' => $categories->values()->get(4)->id,
            'city_id' => $melbourne->id,
            'suburb_id' => $melbourneSuburbs->values()->get(1)->id,
            'title' => 'Garden Landscaping',
            'slug' => 'garden-landscaping',
            'description' => 'Transform your garden. Design and implementation.',
            'pricing_model' => PricingModel::Fixed,
            'price' => 500.00,
            'status' => ListingStatus::Approved,
        ]);

        $listings[] = Listing::create([
            'user_id' => $provider2->id,
            'category_id' => $categories->first()->id,
            'city_id' => $sydney->id,
            'suburb_id' => $sydneySuburbs->values()->get(3)->id,
            'title' => 'Tutoring - Maths & Science',
            'slug' => 'tutoring-maths-science',
            'description' => 'Experienced tutor for high school students.',
            'pricing_model' => PricingModel::Hourly,
            'price' => 60.00,
            'status' => ListingStatus::Suspended,
        ]);

        // Enquiries (for approved listings)
        $approvedListing = $listings[0];
        Enquiry::create([
            'listing_id' => $approvedListing->id,
            'name' => 'Sarah Jones',
            'email' => 'sarah@example.com',
            'message' => 'Hi, I need a plumber for a leaky tap. When are you available?',
            'enquiry_token' => Enquiry::generateToken(),
        ]);

        // Moderation notes (for rejected listing)
        $rejectedListing = $listings[3];
        ModerationNote::create([
            'listing_id' => $rejectedListing->id,
            'user_id' => $admin->id,
            'note' => 'Please ask user to add photos.',
        ]);
    }
}
