<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\PricingModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'category_id', 'city_id', 'suburb_id',
        'title', 'slug', 'description', 'pricing_model', 'price',
        'status', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => ListingStatus::class,
            'pricing_model' => PricingModel::class,
            'price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function suburb(): BelongsTo
    {
        return $this->belongsTo(Suburb::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): ?ListingImage
    {
        return $this->images->first();
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function moderationNotes(): HasMany
    {
        return $this->hasMany(ModerationNote::class);
    }

    public function isApproved(): bool
    {
        return $this->status === ListingStatus::Approved;
    }

    public function isPendingApproval(): bool
    {
        return $this->status === ListingStatus::PendingApproval;
    }

    public function scopeApproved($query)
    {
        return $query->where('status', ListingStatus::Approved);
    }

    public static function generateSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }
        return $slug;
    }
}
