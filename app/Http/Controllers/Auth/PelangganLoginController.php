<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PelangganLoginController extends Controller
{
    public function showLoginForm() {
        return view('auth.login_pelanggan');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'no_kontrol' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('pelanggan')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('pelanggan.dashboard');
        }

        return back()->with('error', 'Nomor Kontrol atau Password salah!');
    }

    public function logout(Request $request) {
        Auth::guard('pelanggan')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Tambahkan ini di dalam class PelangganLoginController
    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password_pelanggan');
    }

    // TAMBAHKAN FUNGSI INI
    public function editProfil()
    {
        // Mengambil data pelanggan yang sedang login menggunakan guard pelanggan
        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Mengarahkan ke file view yang akan kita buat nanti
        return view('user.edit', compact('pelanggan'));
    }

    public function updateProfil(Request $request)
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed', // field konfirmasi harus bernama password_confirmation
        ]);

        // Update nama
        $pelanggan->name = $request->nama;
        
        // Jika password diisi, maka update passwordnya
        if ($request->filled('password')) {
            $pelanggan->password = Hash::make($request->password);
        }

        $pelanggan->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}