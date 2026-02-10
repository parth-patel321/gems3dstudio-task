<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Services\ListingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(
        protected ListingService $listingService
    ) {}

    public function index(): View
    {
        $listings = auth()->user()
            ->listings()
            ->with(['category', 'city', 'suburb', 'images'])
            ->latest()
            ->paginate(15);

        return view('provider.listings.index', ['listings' => $listings]);
    }

    public function create(): View
    {
        $this->authorize('create', Listing::class);

        return view('provider.listings.create', [
            'categories' => Category::orderBy('name')->get(),
            'cities' => City::with('suburbs')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['images'] = $request->hasFile('images') ? $request->file('images') : [];

        $listing = $this->listingService->create(auth()->user(), $data);

        return redirect()
            ->route('provider.listings.show', $listing)
            ->with('success', 'Listing created.');
    }

    public function show(Listing $listing): View|RedirectResponse
    {
        $this->authorize('view', $listing);

        $listing->load(['category', 'city', 'suburb', 'images']);

        return view('provider.listings.show', ['listing' => $listing]);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        $listing->load(['category', 'city', 'suburb', 'images']);

        return view('provider.listings.edit', [
            'listing' => $listing,
            'categories' => Category::orderBy('name')->get(),
            'cities' => City::with('suburbs')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        $data = $request->validated();
        $data['images'] = $request->hasFile('images') ? $request->file('images') : [];
        $data['delete_images'] = $request->input('delete_images', []);

        $this->listingService->update($listing, $data);

        return redirect()
            ->route('provider.listings.show', $listing)
            ->with('success', 'Listing updated.');
    }

    public function submit(Listing $listing): RedirectResponse
    {
        $this->authorize('submit', $listing);

        $this->listingService->submitForApproval($listing);

        return redirect()
            ->route('provider.listings.show', $listing)
            ->with('success', 'Listing submitted for approval.');
    }

    public function resubmit(Listing $listing): RedirectResponse
    {
        $this->authorize('submit', $listing);

        $this->listingService->resubmitAfterRejection($listing);

        return redirect()
            ->route('provider.listings.show', $listing)
            ->with('success', 'Listing resubmitted for approval.');
    }
}
