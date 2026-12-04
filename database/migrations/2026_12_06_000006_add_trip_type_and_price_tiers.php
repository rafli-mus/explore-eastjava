<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jenis trip (open/private) + harga bertingkat per jumlah peserta.
 * Private trip makin ramai makin murah per orang, open trip harga flat per orang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('trip_type', 10)->default('private')->after('slug'); // open | private
            $table->string('schedule', 120)->nullable()->after('meeting_point'); // jadwal open trip, mis. "Setiap Sabtu"
        });

        Schema::create('package_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('min_pax'); // berlaku mulai jumlah peserta ini
            $table->unsignedInteger('price');       // harga per orang
            $table->unique(['package_id', 'min_pax']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_prices');
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn(['trip_type', 'schedule']));
    }
};
