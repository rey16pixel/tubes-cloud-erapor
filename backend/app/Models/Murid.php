<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    use HasFactory;

    // Ini kunci utama agar data bisa masuk ke database
 protected $fillable = [
    'nis', 'nama', 'kelas', 'agama', 'pend', 'bahasa_indonesia', 'matematika', 'ipa', 'ips'
];
}