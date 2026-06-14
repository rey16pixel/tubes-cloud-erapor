<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Nilai;

class RaporController extends Controller
{
    // 1. Mengambil semua data murid beserta nilainya
    public function index()
    {
        // Mengambil murid + direlasikan dengan tabel nilai
        $data = Murid::with('nilai')->get(); 
        return response()->json($data);
    }

    // 2. Mendaftarkan murid baru
    public function storeMurid(Request $request)
    {
        $murid = Murid::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
        ]);

        // Otomatis membuatkan baris nilai kosong (belum dinilai) untuk murid ini
        Nilai::create([
            'murid_id' => $murid->id
        ]);

        return response()->json([
            'message' => 'Murid berhasil didaftarkan!', 
            'data' => $murid
        ]);
    }

    // 3. Menyimpan/Mengupdate nilai rapor murid
    public function updateNilai(Request $request, $murid_id)
    {
        // Cari data nilai berdasarkan ID murid
        $nilai = Nilai::where('murid_id', $murid_id)->first();
        
        if(!$nilai) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Simpan nilai baru yang dikirim dari Frontend
        $nilai->update([
            'agama' => $request->agama,
            'pkn' => $request->pkn,
            'indo' => $request->indo,
            'mtk' => $request->mtk,
            'ipa' => $request->ipa,
            'ips' => $request->ips,
        ]);

        return response()->json(['message' => 'Nilai berhasil disimpan ke Database!']);
    }
}