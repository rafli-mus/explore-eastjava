<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Transaksi: pemesanan paket wisata, add-on yang dipilih, pembayaran, dan ulasan.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->date('travel_date');
            $table->unsignedTinyInteger('pax');
            $table->unsignedInteger('price_per_pax'); // harga paket saat dipesan (snapshot)
            $table->unsignedInteger('addons_total')->default(0);
            $table->unsignedInteger('total_price');
            $table->string('contact_name', 100);
            $table->string('contact_phone', 20);
            $table->string('pickup_point', 150)->nullable();
            $table->string('notes', 500)->nullable();
            $table->string('status', 20)->default('pending'); // pending | confirmed | done | cancelled
            $table->timestamps();

            $table->index(['status', 'travel_date']);
        });

        Schema::create('addon_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('addon_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('quantity');
            $table->unsignedInteger('price'); // harga satuan saat dipesan
            $table->unsignedInteger('subtotal');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20); // dp | pelunasan | lunas
            $table->unsignedInteger('amount');
            $table->string('proof_photo');
            $table->string('status', 20)->default('pending'); // pending | verified | rejected
            $table->string('admin_note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('addon_order');
        Schema::dropIfExists('orders');
    }
};
