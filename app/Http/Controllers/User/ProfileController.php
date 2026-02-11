<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Tarif;

class ProfileController extends Controller
{
    public function edit()
    {
        // PENTING: Gunakan guard pelanggan
        $user = Auth::guard('pelanggan')->user(); 
        
        // Sesuaikan dengan lokasi file blade kamu: resources/views/user/edit.blade.php
        return view('user.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('pelanggan')->user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Gunakan kolom 'name' sesuai database pelanggans kamu
        $user->name = $request->nama;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // --- FITUR GANTI TARIF (Tambahkan ini) ---
    public function indexTarif()
    {
        $tarifs = Tarif::all();
        //dd($tarifs->first()->toArray());

        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Pastikan kamu sudah buat file resources/views/user/tarif.blade.php
        return view('user.tarif', compact('tarifs', 'pelanggan'));
    }

    public function updateTarif(Request $request)
    {
        $request->validate([
            'tarif_id' => 'required|exists:tarifs,id',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Update kolom sesuai database kamu
        $pelanggan->update([
            'jenis_plg_id' => $request->tarif_id
        ]);

        return redirect()->route('pelanggan.dashboard')->with('success', 'Golongan tarif berhasil diperbarui!');
    }
}