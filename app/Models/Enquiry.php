<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Enquiry extends Model
{
    protected $fillable = ['listing_id', 'name', 'email', 'message', 'enquiry_token'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public static function generateToken(): string
    {
        return Str::random(64);
    }
}
