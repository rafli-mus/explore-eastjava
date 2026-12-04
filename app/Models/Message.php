<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pesan dari form kontak: pertanyaan umum, trip custom, atau sewa mobil.
 */
class Message extends Model
{
    public const SUBJECTS = [
        'umum' => 'Pertanyaan umum',
        'custom' => 'Trip custom / rombongan',
        'sewa' => 'Sewa mobil',
        'kerjasama' => 'Kerja sama',
    ];

    protected $fillable = ['name', 'phone', 'email', 'subject', 'vehicle_id', 'date_needed', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['date_needed' => 'date', 'read_at' => 'datetime'];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function subjectLabel(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }
}
