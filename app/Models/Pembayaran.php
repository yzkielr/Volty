<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dengan standar Laravel
    protected $table = 'pembayarans';

    // Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'id_pemakaian',
        'tanggal_bayar',
        'total_bayar',
        'id_user', // Kolom petugas (boleh null untuk bayar mandiri)
    ];

    // Relasi balik ke Pemakaian
    public function pemakaian()
    {
        return $this->belongsTo(Pemakaian::class, 'id_pemakaian');
    }
}