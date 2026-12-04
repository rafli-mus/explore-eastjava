<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Accommodation extends Model
{
    public const TYPES = ['hotel' => 'Hotel', 'resort' => 'Resort', 'villa' => 'Villa', 'homestay' => 'Homestay', 'guesthouse' => 'Guesthouse', 'surf camp' => 'Surf Camp'];

    protected $fillable = [
        'name', 'slug', 'type', 'stars', 'kecamatan', 'kabupaten', 'price_per_night',
        'facilities', 'description', 'photo', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'price_per_night' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Satu penginapan dipakai di banyak paket.
    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** @return list<string> */
    public function facilityList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->facilities))));
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }
}
