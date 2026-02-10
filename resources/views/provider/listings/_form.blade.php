{{-- Listing Details --}}
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-5">Listing Details</h2>
    <div class="space-y-5">
        <div>
            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Title <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $listing?->title) }}" required
                placeholder="e.g. Professional Plumbing Services"
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
            @error('title')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
        <div>
            <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Description <span class="text-red-500">*</span></label>
            <textarea id="description" name="description" rows="5" required
                placeholder="Describe what you're offering in detail..."
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition resize-none">{{ old('description', $listing?->description) }}</textarea>
            <p class="mt-1.5 text-xs text-gray-400">Be specific. Good descriptions get more enquiries.</p>
            @error('description')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
</div>

{{-- Photos --}}
<div class="mt-6 bg-white rounded-xl border border-gray-200 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-5">Photos</h2>

    @if($listing && $listing->images && $listing->images->count())
        <div class="mb-5">
            <p class="text-sm font-medium text-gray-600 mb-3">Current photos:</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                @foreach($listing->images as $image)
                    <div class="relative group rounded-lg overflow-hidden border border-gray-200 aspect-square">
                        <img src="{{ $image->url }}" alt="Listing photo" class="w-full h-full object-cover">
                        <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer flex flex-col items-center justify-center">
                            <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="w-4 h-4 text-red-600 rounded border-white/50 focus:ring-red-500">
                            <span class="text-white text-xs mt-1.5 font-medium">Remove</span>
                        </label>
                    </div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-gray-400">Hover a photo and tick to remove it when you save.</p>
        </div>
    @endif

    <div>
        <label for="images" class="block text-sm font-semibold text-gray-700 mb-1.5">Upload photos</label>
        <div class="mt-1 flex justify-center px-6 pt-6 pb-7 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 transition-colors cursor-pointer" onclick="document.getElementById('images').click()">
            <div class="text-center">
                <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="mt-3 text-sm text-gray-600"><span class="font-semibold text-teal-600">Click to upload</span> or drag and drop</p>
                <p class="mt-1 text-xs text-gray-400">Max 5 photos &middot; JPG, PNG, WebP or GIF &middot; 5 MB each</p>
                <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only">
            </div>
        </div>
        @error('images')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('images.*')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Category & Location --}}
<div class="mt-6 bg-white rounded-xl border border-gray-200 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-5">Category & Location</h2>
    <div class="space-y-5">
        <div>
            <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
            <select id="category_id" name="category_id" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                <option value="">Select a category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $listing?->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label for="city_id" class="block text-sm font-semibold text-gray-700 mb-1.5">City <span class="text-red-500">*</span></label>
                <select id="city_id" name="city_id" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                    style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                    <option value="">Select city</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected(old('city_id', $listing?->city_id) == $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
                @error('city_id')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="suburb_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Suburb <span class="text-gray-400 font-normal">(optional)</span></label>
                <select id="suburb_id" name="suburb_id"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                    style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                    <option value="">Select suburb</option>
                    @foreach($cities as $city)
                        @foreach($city->suburbs as $sub)
                            <option value="{{ $sub->id }}" data-city="{{ $city->id }}" @selected(old('suburb_id', $listing?->suburb_id) == $sub->id)>{{ $city->name }} / {{ $sub->name }}</option>
                        @endforeach
                    @endforeach
                </select>
                @error('suburb_id')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Pricing --}}
<div class="mt-6 bg-white rounded-xl border border-gray-200 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-5">Pricing</h2>
    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="pricing_model" class="block text-sm font-semibold text-gray-700 mb-1.5">Pricing model <span class="text-red-500">*</span></label>
            <select id="pricing_model" name="pricing_model" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                <option value="fixed" @selected(old('pricing_model', $listing?->pricing_model?->value) == 'fixed')>Fixed price</option>
                <option value="hourly" @selected(old('pricing_model', $listing?->pricing_model?->value) == 'hourly')>Per hour</option>
            </select>
            @error('pricing_model')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="price" class="block text-sm font-semibold text-gray-700 mb-1.5">Price <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500 text-sm font-medium pointer-events-none">$</span>
                <input type="number" id="price" name="price" value="{{ old('price', $listing?->price) }}" step="0.01" min="0" required
                    placeholder="0.00"
                    class="w-full pl-8 pr-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
            </div>
            @error('price')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
