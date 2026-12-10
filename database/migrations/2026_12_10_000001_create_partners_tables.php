<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel untuk alur mitra:
 * - partners        : usaha mitra (kendaraan / guide / penginapan), satu akun login per usaha.
 * - package_partner : mitra yang menjalankan sebuah paket, beserta hari & jam tugasnya.
 * - partner_tasks   : tugas (pesan) yang diterima mitra untuk satu pesanan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('type', 20); // kendaraan | guide | penginapan
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('kabupaten', 60);
            $table->foreignId('accommodation_id')->nullable()->constrained()->nullOnDelete(); // khusus penginapan
            $table->string('vehicle_info')->nullable(); // khusus kendaraan, mis. "Jip 4x4 Hardtop, 4 unit"
            $table->string('languages')->nullable();    // khusus guide, mis. "Indonesia, Inggris"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('package_partner', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained()->restrictOnDelete();
            $table->string('role', 20);                          // kendaraan | guide | penginapan
            $table->unsignedTinyInteger('day')->default(1);      // hari ke berapa tugas dimulai
            $table->time('time');                                // jam jemput / standby / check-in
            $table->string('location', 150)->nullable();         // titik kumpul / alamat
            $table->unsignedTinyInteger('nights')->default(0);   // khusus penginapan
            $table->string('instructions', 255)->nullable();     // catatan tetap dari admin
            $table->timestamps();
        });

        Schema::create('partner_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained()->restrictOnDelete();
            $table->foreignId('package_partner_id')->nullable()->constrained('package_partner')->nullOnDelete();
            $table->string('role', 20);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('location', 150)->nullable();
            $table->unsignedTinyInteger('pax');
            $table->string('contact_name', 100);
            $table->string('contact_phone', 20);
            $table->string('pickup_point', 150)->nullable();
            $table->text('message');                              // isi pesan (snapshot)
            $table->string('status', 20)->default('baru');       // baru | diterima | ditolak | selesai | dibatalkan
            $table->string('partner_note', 255)->nullable();     // catatan mitra: sopir & plat, nama guide, alasan tolak
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['order_id', 'package_partner_id']);
            $table->index(['partner_id', 'status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_tasks');
        Schema::dropIfExists('package_partner');
        Schema::dropIfExists('partners');
    }
};
