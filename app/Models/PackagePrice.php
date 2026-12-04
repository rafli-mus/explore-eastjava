<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Harga per orang untuk jumlah peserta tertentu (berlaku mulai min_pax).
 */
class PackagePrice extends Model
{
    public $timestamps = false;

    protected $fillable = ['package_id', 'min_pax', 'price'];

    protected function casts(): array
    {
        return ['min_pax' => 'integer', 'price' => 'integer'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
