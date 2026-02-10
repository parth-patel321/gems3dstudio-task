<?php

namespace App\Http\Requests;

use App\Enums\PricingModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('listing')) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category_id' => ['required', 'exists:categories,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'suburb_id' => ['nullable', 'exists:suburbs,id'],
            'pricing_model' => ['required', Rule::enum(PricingModel::class)],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
