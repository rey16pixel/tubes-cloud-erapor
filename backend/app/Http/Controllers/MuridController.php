<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Murid;

class MuridController extends Controller
{
    // Ambil Semua Data
    public function index()
    {
        return response()->json(Murid::all());
    }

    // Tambah Data Baru
    public function store(Request $request)
    {
        $murid = Murid::create($request->all());
        return response()->json(['message' => 'Data berhasil ditambahkan!', 'data' => $murid]);
    }

    // Update/Edit Data
   public function update(Request $request, $id)
{
    $murid = Murid::findOrFail($id);
    
    // Cara "Brute Force" untuk menyimpan
    $murid->agama = $request->agama;
    $murid->pend = $request->pend;
    $murid->bahasa_indonesia = $request->bahasa_indonesia;
    $murid->matematika = $request->matematika;
    $murid->ipa = $request->ipa;
    $murid->ips = $request->ips;
    $murid->save();
    
    return response()->json(['message' => 'Sukses']);
}
    // Hapus Data
    public function destroy($id)
    {
        $murid = Murid::find($id);
        if (!$murid) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $murid->delete();
        return response()->json(['message' => 'Data berhasil dihapus!']);
    }

    // Fitur Ranking (Urutkan dari nilai tertinggi)
    public function ranking()
    {
        $ranking = Murid::orderByDesc('nilai')->get();
        return response()->json($ranking);
    }
}