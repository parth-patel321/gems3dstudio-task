<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    public function suburbs(): HasMany
    {
        return $this->hasMany(Suburb::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
}
