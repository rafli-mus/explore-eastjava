<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    public const TYPES = [
        'open' => 'Open Trip',
        'private' => 'Private Trip',
    ];

    protected $fillable = [
        'name', 'slug', 'trip_type', 'accommodation_id', 'duration_days', 'duration_nights', 'price', 'min_pax', 'max_pax',
        'summary', 'description', 'includes', 'excludes', 'itinerary', 'meeting_point', 'schedule', 'photo',
        'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_days' => 'integer',
            'duration_nights' => 'integer',
            'min_pax' => 'integer',
            'max_pax' => 'integer',
            'itinerary' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class);
    }

    // Destinasi yang dikunjungi, diurutkan per hari.
    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withPivot('day')->orderByPivot('day');
    }

    // Mitra pelaksana paket (kendaraan, guide, penginapan), urut hari lalu jam.
    public function partnerAssignments(): HasMany
    {
        return $this->hasMany(PackagePartner::class)->orderBy('day')->orderBy('time');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Harga bertingkat: makin banyak peserta, makin murah per orang.
    public function prices(): HasMany
    {
        return $this->hasMany(PackagePrice::class)->orderBy('min_pax');
    }

    // Harga per orang untuk jumlah peserta tertentu (pakai tier terbesar yang min_pax-nya <= pax).
    public function priceFor(int $pax): int
    {
        $tier = $this->prices->where('min_pax', '<=', $pax)->sortByDesc('min_pax')->first();

        return $tier?->price ?? $this->price;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->trip_type] ?? 'Private Trip';
    }

    public function isOpenTrip(): bool
    {
        return $this->trip_type === 'open';
    }

    public function durationLabel(): string
    {
        return $this->duration_nights > 0
            ? "{$this->duration_days} Hari {$this->duration_nights} Malam"
            : "{$this->duration_days} Hari (tanpa menginap)";
    }

    /** @return list<string> */
    public function includeList(): array
    {
        return self::lines($this->includes);
    }

    /** @return list<string> */
    public function excludeList(): array
    {
        return self::lines($this->excludes);
    }

    // Foto paket; kalau kosong pakai foto destinasi pertama yang punya foto.
    /** Sampul pengganti sementara dari beranda agar foto tidak kembar (false = pakai sampul gradasi). */
    public string|false|null $coverOverride = null;

    public function coverUrl(): ?string
    {
        if ($this->coverOverride !== null) {
            return $this->coverOverride ?: null;
        }

        if ($this->photo) {
            return Storage::url($this->photo);
        }

        return $this->destinations->firstWhere('photo', '!=', null)?->photoUrl();
    }

    public function minimumDp(int $total): int
    {
        return (int) ceil($total * config('wisata.dp_percent') / 100);
    }

    /** @return list<string> */
    private static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\n/', (string) $text))));
    }
}
