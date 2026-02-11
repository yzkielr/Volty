<?php

namespace App\Http\Controllers;

use App\Models\Pemakaian;
use Illuminate\Support\Facades\Auth;

class PelangganTagihanController extends Controller
{
    public function show($id)
    {
        // 1. Ambil data secara manual (tanpa auto-binding)
        $pemakaian = Pemakaian::with(['pelanggan.tarif'])->findOrFail($id);

        // 2. Cek apakah yang login benar-benar pelanggan
        if (!Auth::guard('pelanggan')->check()) {
            return redirect()->route('pelanggan.login');
        }

        $user = Auth::guard('pelanggan')->user();

        // 3. Keamanan: Pastikan no_kontrol cocok
        if ($pemakaian->no_kontrol_id !== $user->no_kontrol) {
            abort(403, 'Akses tidak sah ke tagihan ini.');
        }

        // 4. Arahkan ke view
        return view('user.tagihan.show', compact('pemakaian'));
    }
}