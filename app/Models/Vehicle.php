<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Armada sewa mobil (sudah termasuk driver).
 */
class Vehicle extends Model
{
    public const TYPES = [
        'mpv' => 'MPV',
        'suv' => 'SUV',
        'minibus' => 'Minibus',
        'jeep' => 'Jeep 4x4',
    ];

    protected $fillable = ['name', 'slug', 'type', 'capacity', 'price_per_day', 'description', 'photo', 'is_active'];

    protected function casts(): array
    {
        return ['capacity' => 'integer', 'price_per_day' => 'integer', 'is_active' => 'boolean'];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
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
