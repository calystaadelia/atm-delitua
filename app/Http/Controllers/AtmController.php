<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtmController extends Controller
{
    public function index()
    {
        $atm = DB::select("
            SELECT id, nama_bank, jenis_lokasi, lokasi,
                   jam_operasional, latitude, longitude,
                   ST_AsGeoJSON(geom) as geojson
            FROM atm_deli_tua
            ORDER BY nama_bank
        ");

        $features = array_map(function($row) {
            return [
                'type' => 'Feature',
                'geometry' => json_decode($row->geojson),
                'properties' => [
                    'id'           => $row->id,
                    'nama_bank'    => $row->nama_bank,
                    'jenis_atm'    => $row->jenis_lokasi,
                    'alamat'       => $row->lokasi,
                    'jam_operasi'  => $row->jam_operasional,
                    'kondisi'      => 'Aktif',
                ]
            ];
        }, $atm);

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features
        ]);
    }

    public function tambahForm()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        DB::statement("
            INSERT INTO atm_deli_tua (nama_bank, jenis_lokasi, lokasi, jam_operasional, latitude, longitude, geom)
            VALUES (?, ?, ?, ?, ?, ?, ST_SetSRID(ST_MakePoint(?, ?), 4326))
        ", [
            $request->nama_bank,
            $request->jenis_lokasi,
            $request->lokasi,
            $request->jam_operasional,
            $request->latitude,
            $request->longitude,
            $request->longitude,
            $request->latitude,
        ]);

        return redirect('/')->with('success', 'ATM berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::statement("DELETE FROM atm_deli_tua WHERE id = ?", [$id]);
        return response()->json(['status' => 'ok']);
    }

    public function analisis()
    {
        $data = DB::select("
            SELECT jenis_lokasi, COUNT(*) as jumlah
            FROM atm_deli_tua
            GROUP BY jenis_lokasi
            ORDER BY jumlah DESC
        ");
        return response()->json(['status' => 'ok', 'data' => $data]);
    }

    public function nearest(Request $request)
    {
        $lat    = $request->lat;
        $lng    = $request->lng;
        $radius = $request->radius ?? 1000;

        $data = DB::select("
            SELECT id, nama_bank, lokasi,
                   ROUND(ST_Distance(
                       geom::geography,
                       ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography
                   )::numeric, 2) AS jarak_meter
            FROM atm_deli_tua
            WHERE ST_DWithin(
                geom::geography,
                ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography,
                ?
            )
            ORDER BY jarak_meter
            LIMIT 10
        ", [$lng, $lat, $lng, $lat, $radius]);

        return response()->json(['status' => 'ok', 'data' => $data]);
    }

    public function editForm($id)
    {
        $atm = DB::selectOne("SELECT * FROM atm_deli_tua WHERE id = ?", [$id]);
        return view('edit', compact('atm'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bank' => 'required',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        DB::statement("
            UPDATE atm_deli_tua
            SET nama_bank = ?, jenis_lokasi = ?, lokasi = ?, jam_operasional = ?,
                latitude = ?, longitude = ?,
                geom = ST_SetSRID(ST_MakePoint(?, ?), 4326)
            WHERE id = ?
        ", [
            $request->nama_bank,
            $request->jenis_lokasi,
            $request->lokasi,
            $request->jam_operasional,
            $request->latitude,
            $request->longitude,
            $request->longitude,
            $request->latitude,
            $id,
        ]);

        return redirect('/dashboard')->with('success', 'ATM berhasil diupdate!');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}