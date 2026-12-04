<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Master data penginapan yang dipakai di paket wisata.
     */
    public function up(): void
    {
        Schema::create('accommodations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('type', 30); // hotel | resort | homestay | villa | guesthouse | surf camp
            $table->unsignedTinyInteger('stars')->nullable();
            $table->string('kecamatan', 60);
            $table->string('kabupaten', 60)->default('Banyuwangi');
            $table->unsignedInteger('price_per_night'); // perkiraan harga kamar standar per malam
            $table->string('facilities')->nullable(); // dipisah koma: "AC, Wi-Fi, Sarapan"
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
