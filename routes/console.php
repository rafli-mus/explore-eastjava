<?php

use App\Models\Order;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Batalkan otomatis pesanan "pending" yang belum upload bukti bayar setelah batas waktu.
| Jalankan manual: php artisan orders:expire
| Otomatis (tiap jam): php artisan schedule:work
*/
Artisan::command('orders:expire', function () {
    $batas = now()->subHours(config('wisata.payment_deadline_hours'));

    $jumlah = Order::where('status', Order::STATUS_PENDING)
        ->where('created_at', '<', $batas)
        ->doesntHave('payments')
        ->update(['status' => Order::STATUS_CANCELLED]);

    $this->info("{$jumlah} pesanan kedaluwarsa dibatalkan.");
})->purpose('Batalkan pesanan pending yang tidak dibayar');

Schedule::command('orders:expire')->hourly();
