<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Paket wisata + daftar destinasi di dalamnya (relasi many-to-many) + add-on.
     */
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->foreignId('accommodation_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('duration_days');
            $table->unsignedTinyInteger('duration_nights')->default(0);
            $table->unsignedInteger('price'); // per orang
            $table->unsignedTinyInteger('min_pax')->default(2);
            $table->unsignedTinyInteger('max_pax')->default(15);
            $table->string('summary', 255);
            $table->text('description');
            $table->text('includes'); // satu baris = satu item
            $table->text('excludes')->nullable();
            $table->json('itinerary')->nullable(); // [{day, title, activities: [...]}, ...]
            $table->string('meeting_point', 150)->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destination_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day')->default(1);
            $table->unique(['package_id', 'destination_id']);
        });

        Schema::create('addons', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('description')->nullable();
            $table->unsignedInteger('price');
            $table->string('unit', 10)->default('orang'); // orang | grup
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addons');
        Schema::dropIfExists('destination_package');
        Schema::dropIfExists('packages');
    }
};
