<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// Migration: create_lokasi_table (Point - Titik Bencana)
// =====================================================
return new class extends Migration
{
    public function up(): void
    {
        // TABEL LOKASI (POINT)
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('jenis_bencana'); // banjir, longsor, gempa, tsunami, dll
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->date('tanggal_kejadian')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        // TABEL JALUR (LINESTRING)
        Schema::create('jalur', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalur');
            $table->string('jenis_jalur'); // jalur evakuasi primer, sekunder, darurat
            $table->json('koordinat'); // array [[lng,lat],[lng,lat],...]
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // TABEL WILAYAH (POLYGON)
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wilayah');
            $table->enum('tingkat_risiko', ['tinggi', 'sedang', 'rendah']);
            $table->string('jenis_bencana'); // banjir, longsor, tsunami, dll
            $table->json('koordinat'); // array [[lng,lat],[lng,lat],...] closed polygon
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah');
        Schema::dropIfExists('jalur');
        Schema::dropIfExists('lokasi');
    }
};
