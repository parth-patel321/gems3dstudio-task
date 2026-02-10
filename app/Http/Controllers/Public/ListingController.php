<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Queries\ListingQuery;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(): View
    {
        $listings = ListingQuery::forPublic()
            ->keyword(request('keyword'))
            ->category(request('category'))
            ->city(request('city'))
            ->suburb(request('suburb'))
            ->priceRange(
                request('price_min') ? (float) request('price_min') : null,
                request('price_max') ? (float) request('price_max') : null
            )
            ->sort(request('sort', 'newest'))
            ->paginate(15);

        return view('listings.index', [
            'listings' => $listings,
            'categories' => Category::orderBy('name')->get(),
            'cities' => City::with('suburbs')->orderBy('name')->get(),
        ]);
    }

    public function show(Listing $listing): View
    {
        if (!$listing->status->isVisibleToPublic()) {
            abort(404);
        }

        $listing->load(['category', 'city', 'suburb', 'user:id,name', 'images']);

        $enquiryToken = \Illuminate\Support\Str::random(32);
        session()->put('enquiry_form_token', $enquiryToken);

        return view('listings.show', ['listing' => $listing, 'enquiryToken' => $enquiryToken]);
    }
}
