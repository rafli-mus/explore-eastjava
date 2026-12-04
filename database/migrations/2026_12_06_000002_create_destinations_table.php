<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Master data destinasi wisata.
     */
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('kecamatan', 60);
            $table->string('kabupaten', 60)->default('Banyuwangi');
            $table->text('description');
            $table->unsignedInteger('ticket_price')->default(0); // tiket masuk wisatawan nusantara
            $table->string('opening_hours', 100)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('photo')->nullable();
            $table->string('photo_credit')->nullable(); // "Nama fotografer · lisensi"
            $table->string('photo_source')->nullable(); // URL halaman sumber foto
            $table->boolean('is_hidden_gem')->default(false); // wisata kecil / tersembunyi
            $table->boolean('is_addon')->default(false); // di luar Banyuwangi (mis. Bromo)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
