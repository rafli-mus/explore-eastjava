<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Destination extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'kecamatan', 'kabupaten', 'description', 'ticket_price',
        'opening_hours', 'latitude', 'longitude', 'photo', 'photo_credit', 'photo_source',
        'is_hidden_gem', 'is_addon', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ticket_price' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'is_hidden_gem' => 'boolean',
            'is_addon' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // URL memakai slug: /destinasi/kawah-ijen
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Satu destinasi bisa masuk ke banyak paket, satu paket berisi banyak destinasi.
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class)->withPivot('day');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

    public function location(): string
    {
        return 'Kec. '.$this->kecamatan.', '.$this->kabupaten;
    }

    // Jarak garis lurus (km) ke destinasi lain, rumus haversine.
    public function distanceTo(Destination $other): ?float
    {
        if (! $this->latitude || ! $other->latitude) {
            return null;
        }

        $toRad = fn ($deg) => $deg * M_PI / 180;
        $dLat = $toRad($other->latitude - $this->latitude);
        $dLng = $toRad($other->longitude - $this->longitude);
        $a = sin($dLat / 2) ** 2 + cos($toRad($this->latitude)) * cos($toRad($other->latitude)) * sin($dLng / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
