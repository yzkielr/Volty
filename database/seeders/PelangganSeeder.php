<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\JenisPelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        // Kita ambil semua jenis pelanggan yang sudah dibuat oleh JenisPlgSeeder
        $semuaJenis = JenisPelanggan::all();

        // Pastikan ada data jenis, jika tidak ada kita gunakan ID manual 1, 2, 3
        $idRumah = $semuaJenis->skip(0)->first()->id ?? 1;
        $idBisnis = $semuaJenis->skip(1)->first()->id ?? 2;
        $idIndustri = $semuaJenis->skip(2)->first()->id ?? 3;

        $pelanggan_data = [
            [
                'no_kontrol' => 'NOPLG001',
                'name' => 'Ahmad Sudrajat',
                'alamat' => 'Jl. Merdeka No. 123, Bandung',
                'telepon' => '081234567890',
                'jenis_plg_id' => $idRumah,
                'password' => Hash::make('password123'),
            ],
            [
                'no_kontrol' => 'NOPLG002',
                'name' => 'Toko Makmur Jaya',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'telepon' => '081234567891',
                'jenis_plg_id' => $idBisnis,
                'password' => Hash::make('password123'),
            ],
            [
                'no_kontrol' => 'NOPLG003',
                'name' => 'PT. Maju Bersama',
                'alamat' => 'Jl. Gatot Subroto No. 67, Bandung',
                'telepon' => '081234567892',
                'jenis_plg_id' => $idIndustri,
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($pelanggan_data as $data) {
            Pelanggan::updateOrCreate(
                ['no_kontrol' => $data['no_kontrol']],
                $data
            );
        }
    }
}