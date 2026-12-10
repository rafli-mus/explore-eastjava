<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris "mitra pelaksana" sebuah paket.
 * Contoh: Paket Bromo -> Jip Bromo, hari 1, jam 02:30, titik kumpul Tumpang.
 */
class PackagePartner extends Model
{
    protected $table = 'package_partner';

    protected $fillable = ['package_id', 'partner_id', 'role', 'day', 'time', 'location', 'nights', 'instructions'];

    protected function casts(): array
    {
        return ['day' => 'integer', 'nights' => 'integer'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}
