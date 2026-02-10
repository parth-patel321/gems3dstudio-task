<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectListingRequest extends ModerationRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);
    }
}
