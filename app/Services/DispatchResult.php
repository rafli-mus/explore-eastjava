<?php

namespace App\Services;

/**
 * Hasil pengiriman tugas ke mitra untuk satu pesanan.
 */
final class DispatchResult
{
    public function __construct(
        public readonly int $created,
        public readonly int $skippedInactive,
        public readonly bool $noPartners,
    ) {}

    // Pesan peringatan untuk admin (null jika semua lancar).
    public function warning(): ?string
    {
        if ($this->noPartners) {
            return 'Paket ini belum punya mitra. Tugas tidak terkirim.';
        }

        return $this->skippedInactive > 0
            ? "{$this->skippedInactive} mitra nonaktif dilewati. Pasang mitra pengganti di paket lalu alihkan tugas."
            : null;
    }
}
