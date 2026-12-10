<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Transaksi pemesanan paket wisata.
 */
class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_DONE = 'done';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Pembayaran',
        self::STATUS_CONFIRMED => 'Terkonfirmasi',
        self::STATUS_DONE => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    protected $fillable = [
        'code', 'user_id', 'package_id', 'travel_date', 'pax', 'price_per_pax', 'addons_total',
        'total_price', 'contact_name', 'contact_phone', 'pickup_point', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'pax' => 'integer',
            'price_per_pax' => 'integer',
            'addons_total' => 'integer',
            'total_price' => 'integer',
        ];
    }

    // URL pesanan memakai kode: /pesanan/EJ-261206-AB12
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Add-on yang dipilih + harga saat dipesan (tabel pivot addon_order).
    public function addons(): BelongsToMany
    {
        return $this->belongsToMany(Addon::class)->withPivot(['quantity', 'price', 'subtotal']);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Tugas yang dikirim ke mitra untuk pesanan ini.
    public function partnerTasks(): HasMany
    {
        return $this->hasMany(PartnerTask::class);
    }

    /**
     * Tim perjalanan untuk ditampilkan ke client: satu tugas terbaru per peran
     * (kendaraan, guide, penginapan), mengabaikan yang ditolak / dibatalkan.
     */
    public function partnerTeam(): \Illuminate\Support\Collection
    {
        return $this->partnerTasks
            ->whereNotIn('status', [PartnerTask::STATUS_DITOLAK, PartnerTask::STATUS_DIBATALKAN])
            ->sortByDesc('id')
            ->unique('role')
            ->sortBy(fn ($t) => array_search($t->role, array_keys(Partner::TYPES), true))
            ->values();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'EJ-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function endDate()
    {
        return $this->travel_date->copy()->addDays(max(0, $this->package->duration_days - 1));
    }

    public function paidAmount(): int
    {
        return (int) $this->payments->where('status', Payment::STATUS_VERIFIED)->sum('amount');
    }

    public function remainingAmount(): int
    {
        return max(0, $this->total_price - $this->paidAmount());
    }

    public function minimumDp(): int
    {
        return (int) ceil($this->total_price * config('wisata.dp_percent') / 100);
    }

    public function isFullyPaid(): bool
    {
        return $this->remainingAmount() === 0;
    }

    public function hasPendingPayment(): bool
    {
        return $this->payments->contains('status', Payment::STATUS_PENDING);
    }

    public function canUploadPayment(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)
            && ! $this->isFullyPaid()
            && ! $this->hasPendingPayment();
    }

    public function canBeCancelled(): bool
    {
        return $this->status === self::STATUS_PENDING && $this->paidAmount() === 0;
    }
}
