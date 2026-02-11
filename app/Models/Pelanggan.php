<?php

namespace App\Models;

// 1. Ganti User biasa menjadi Authenticatable
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// 2. Pastikan extends Authenticatable, bukan Model biasa
class Pelanggan extends Authenticatable 
{
    use HasFactory, Notifiable;

    protected $table = 'pelanggans';

    protected $fillable = [
        'no_kontrol',
        'name',
        'alamat',
        'telepon',
        'jenis_plg_id',
        'password',
    ];

    // 3. Sembunyikan password saat data dipanggil
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Tambahkan ini di dalam class Pelanggan
    public function tarif()
    {
        // Sesuaikan 'jenis_plg_id' dengan nama kolom foreign key di tabel pelanggans kamu
        // Jika kolomnya bernama 'id_tarif', ganti 'jenis_plg_id' menjadi 'id_tarif'
        return $this->belongsTo(Tarif::class, 'jenis_plg_id', 'id'); 
    }
}