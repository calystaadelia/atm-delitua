<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Atm extends Model
{
    protected $table = 'atm';

    protected $fillable = [
        'nama_bank',
        'jenis_atm',
        'alamat',
        'kelurahan',
        'jam_operasi',
        'kondisi',
        'latitude',
        'longitude',
    ];

    // Auto update kolom geom saat simpan data
    protected static function booted()
    {
        static::saving(function ($atm) {
            if ($atm->latitude && $atm->longitude) {
                DB::statement("
                    UPDATE atm SET geom = ST_SetSRID(ST_MakePoint(?, ?), 4326)
                    WHERE id = ?
                ", [$atm->longitude, $atm->latitude, $atm->id]);
            }
        });
    }
}