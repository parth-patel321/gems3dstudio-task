<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:5000'],
            '_enquiry_token' => [
                'required',
                'string',
                function (string $attr, mixed $value, \Closure $fail): void {
                    $expected = session('enquiry_form_token');
                    if (!$expected || $value !== $expected) {
                        $fail('This form has already been submitted or the session expired. Please refresh and try again.');
                    }
                },
            ],
        ];
    }

    /**
     * Consume the token after validation to prevent double-submit.
     */
    protected function passedValidation(): void
    {
        session()->forget('enquiry_form_token');
    }
}
