<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerationRequest;
use App\Http\Requests\RejectListingRequest;
use App\Models\Listing;
use App\Services\ModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function __construct(
        protected ModerationService $moderationService
    ) {}

    public function index(): View
    {
        $pendingListings = Listing::query()
            ->where('status', 'pending_approval')
            ->with(['category', 'city', 'user:id,name', 'images'])
            ->latest()
            ->paginate(15);

        return view('admin.moderation.index', ['listings' => $pendingListings]);
    }

    public function approve(ModerationRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('moderate', $listing);

        $this->moderationService->approve($listing, auth()->user(), $request->input('note'));

        return redirect()
            ->route('admin.moderation.index')
            ->with('success', 'Listing approved.');
    }

    public function reject(RejectListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('moderate', $listing);

        $this->moderationService->reject(
            $listing,
            auth()->user(),
            $request->input('rejection_reason'),
            $request->input('note')
        );

        return redirect()
            ->route('admin.moderation.index')
            ->with('success', 'Listing rejected.');
    }

    public function suspend(ModerationRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('moderate', $listing);

        $this->moderationService->suspend($listing, auth()->user(), $request->input('note'));

        return redirect()
            ->back()
            ->with('success', 'Listing suspended.');
    }

    public function unsuspend(ModerationRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('moderate', $listing);

        $this->moderationService->unsuspend($listing, auth()->user(), $request->input('note'));

        return redirect()
            ->back()
            ->with('success', 'Listing reactivated.');
    }
}
