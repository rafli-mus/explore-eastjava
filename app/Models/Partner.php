<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Usaha mitra: penyedia kendaraan, guide, atau penginapan.
 * Satu mitra punya satu akun login (user dengan role "mitra").
 */
class Partner extends Model
{
    public const TYPE_KENDARAAN = 'kendaraan';
    public const TYPE_GUIDE = 'guide';
    public const TYPE_PENGINAPAN = 'penginapan';

    public const TYPES = [
        self::TYPE_KENDARAAN => 'Kendaraan',
        self::TYPE_GUIDE => 'Guide',
        self::TYPE_PENGINAPAN => 'Penginapan',
    ];

    protected $fillable = [
        'user_id', 'name', 'type', 'phone', 'email', 'address', 'kabupaten',
        'accommodation_id', 'vehicle_info', 'languages', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PartnerTask::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
