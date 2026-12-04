<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Layanan tambahan yang bisa dipilih saat memesan paket (mis. ekstensi Bromo, dokumentasi).
 */
class Addon extends Model
{
    protected $fillable = ['name', 'description', 'price', 'unit', 'destination_id', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'is_active' => 'boolean'];
    }

    // Add-on bisa terkait satu destinasi (contoh: Ekstensi Bromo -> Gunung Bromo).
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)->withPivot(['quantity', 'price', 'subtotal']);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Harga add-on untuk sejumlah peserta: per orang dikali pax, per grup cukup sekali.
    public function quantityFor(int $pax): int
    {
        return $this->unit === 'orang' ? $pax : 1;
    }
}
