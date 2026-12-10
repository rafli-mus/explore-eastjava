<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tugas yang diterima mitra untuk satu pesanan.
 * Dibuat otomatis saat pembayaran pertama pesanan diverifikasi admin.
 */
class PartnerTask extends Model
{
    public const STATUS_BARU = 'baru';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUSES = [
        self::STATUS_BARU => 'Baru',
        self::STATUS_DITERIMA => 'Diterima',
        self::STATUS_DITOLAK => 'Ditolak',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    protected $fillable = [
        'order_id', 'partner_id', 'package_partner_id', 'role', 'starts_at', 'ends_at', 'location', 'pax',
        'contact_name', 'contact_phone', 'pickup_point', 'message', 'status', 'partner_note', 'responded_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'responded_at' => 'datetime',
            'completed_at' => 'datetime',
            'pax' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PackagePartner::class, 'package_partner_id');
    }

    // Tugas yang masih berjalan (belum ditolak, selesai, atau dibatalkan).
    public function isOpen(): bool
    {
        return in_array($this->status, [self::STATUS_BARU, self::STATUS_DITERIMA], true);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
