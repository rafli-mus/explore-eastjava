<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Armada sewa mobil + driver.
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->string('type', 30);                    // mpv | suv | minibus | jeep
            $table->unsignedTinyInteger('capacity');
            $table->unsignedInteger('price_per_day');      // 12 jam, termasuk driver & BBM dalam kota
            $table->string('description', 500)->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Artikel / tips wisata.
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // penulis (admin)
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('excerpt', 300);
            $table->text('body');
            $table->string('cover')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // Pesan dari form kontak (termasuk permintaan sewa mobil / trip custom).
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('subject', 30); // umum | custom | sewa | kerjasama
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date_needed')->nullable();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('vehicles');
    }
};
