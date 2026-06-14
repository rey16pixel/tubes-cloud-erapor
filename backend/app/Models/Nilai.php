<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom nilai untuk diisi
    protected $fillable = [
        'murid_id', 'agama', 'pkn', 'indo', 'mtk', 'ipa', 'ips'
    ];

    // Memberi tahu Laravel kalau nilai ini adalah milik seorang Murid
    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }
}