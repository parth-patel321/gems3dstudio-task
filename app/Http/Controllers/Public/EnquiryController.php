<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\EnquiryService;
use App\Http\Requests\StoreEnquiryRequest;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    public function __construct(
        protected EnquiryService $enquiryService
    ) {}

    public function store(StoreEnquiryRequest $request, Listing $listing): RedirectResponse
    {
        if (!$listing->status->isVisibleToPublic()) {
            abort(404);
        }

        $enquiry = $this->enquiryService->create($listing, $request->validated());

        session()->flash('enquiry_success', true);
        session()->put('last_enquiry_token', $enquiry->enquiry_token);

        return redirect()
            ->route('listings.show', $listing)
            ->with('success', 'Your enquiry has been sent.');
    }
}
