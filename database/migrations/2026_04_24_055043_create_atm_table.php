<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atm', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank', 100);
            $table->string('jenis_atm', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('jam_operasi', 50)->nullable();
            $table->string('kondisi', 50)->default('Aktif');
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->timestamps();
        });

        // Tambah kolom geometry (PostGIS) — tidak bisa lewat Blueprint biasa
        DB::statement('ALTER TABLE atm ADD COLUMN geom GEOMETRY(Point, 4326)');
        DB::statement('CREATE INDEX idx_atm_geom ON atm USING GIST(geom)');
    }

    public function down(): void
    {
        Schema::dropIfExists('atm');
    }
};