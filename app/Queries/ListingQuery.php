<?php

namespace App\Queries;

use App\Enums\ListingStatus;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ListingQuery
{
    public function __construct(
        protected Builder $query
    ) {}

    public static function forPublic(): self
    {
        return new self(
            Listing::query()
                ->where('status', ListingStatus::Approved)
                ->with(['category', 'city', 'suburb', 'user:id,name', 'images'])
        );
    }

    public function keyword(?string $keyword): self
    {
        if (empty($keyword)) {
            return $this;
        }
        $term = "%{$keyword}%";
        $this->query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', $term)
                ->orWhere('description', 'like', $term);
        });

        return $this;
    }

    public function category(?int $categoryId): self
    {
        if ($categoryId) {
            $this->query->where('category_id', $categoryId);
        }

        return $this;
    }

    public function city(?int $cityId): self
    {
        if ($cityId) {
            $this->query->where('city_id', $cityId);
        }

        return $this;
    }

    public function suburb(?int $suburbId): self
    {
        if ($suburbId) {
            $this->query->where('suburb_id', $suburbId);
        }

        return $this;
    }

    public function priceRange(?float $min, ?float $max): self
    {
        if ($min !== null) {
            $this->query->where('price', '>=', $min);
        }
        if ($max !== null) {
            $this->query->where('price', '<=', $max);
        }

        return $this;
    }

    public function sort(string $sort = 'newest'): self
    {
        match ($sort) {
            'price_asc' => $this->query->orderBy('price', 'asc'),
            'price_desc' => $this->query->orderBy('price', 'desc'),
            'relevance' => $this->query->orderBy('created_at', 'desc'),
            default => $this->query->orderBy('created_at', 'desc'),
        };

        return $this;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->query->paginate($perPage)->withQueryString();
    }

    public function get(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query->get();
    }
}
