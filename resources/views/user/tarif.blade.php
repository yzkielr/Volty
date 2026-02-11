{{-- Class: Komponen Layout Utama (x-app-layout) yang membungkus seluruh desain halaman --}}
<x-app-layout>
    {{-- Prosedur: Menentukan isi untuk bagian 'header' di layout utama --}}
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Ganti Golongan Tarif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-4">
                {{-- Data: Navigasi link kembali menggunakan sistem penamaan route (Named Route) --}}
                <a href="{{ route('pelanggan.dashboard') }}" class="text-blue-600 font-bold hover:underline">← Kembali ke Dashboard</a>

                {{-- Prosedur: Menampilkan kartu ringkasan tarif yang sedang aktif saat ini --}}
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border-l-4 border-indigo-500">
                    <p class="text-sm text-gray-600">Tarif Anda Saat Ini:</p>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-lg text-indigo-700">
                            {{-- Menggunakan logic label yang sama --}}
                            @if(($pelanggan->tarif->tarif_kwh ?? 0) <= 1400) Rumah Tangga @else Bisnis/Industri @endif
                        </span>
                        {{-- Visual: Badge penanda status aktif --}}
                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 text-xs rounded-full">Aktif</span>
                    </div>
                    {{-- Fungsi: format angka ke format mata uang Rupiah --}}
                    <p class="text-xs text-gray-500 italic">Rp {{ number_format($pelanggan->tarif->tarif_kwh ?? 0, 0, ',', '.') }}/kWh</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                {{-- Prosedur: Form pengiriman data menggunakan metode POST ke Controller --}}    
                <form action="{{ route('pelanggan.tarif.update') }}" method="POST">
                    {{-- Eksepsi Keamanan: Wajib ada di Laravel untuk mencegah serangan CSRF (Cross-Site Request Forgery) --}}
                        @csrf
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Golongan Tarif Baru</label>
                                {{-- Parameter: 'tarif_id' adalah nama field yang akan dikirim ke backend --}}
                                <select name="tarif_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    {{-- Prosedur: Perulangan (Looping) data koleksi $tarifs dari database --}}
                                    @foreach($tarifs as $t)
                                        @php
                                            // Logika penentuan label berdasarkan tarif_kwh agar sama dengan Admin
                                            // Kita gunakan angka dari hasil dd kamu (1352) sebagai patokan
                                            if($t->tarif_kwh <= 1000) {
                                                $label = 'Sosial / Subsidi';
                                                $color = 'text-green-600';
                                            } elseif($t->tarif_kwh > 1000 && $t->tarif_kwh <= 1400) {
                                                $label = 'Rumah Tangga';
                                                $color = 'text-blue-600';
                                            } elseif($t->tarif_kwh > 1400 && $t->tarif_kwh <= 1550) {
                                                $label = 'Bisnis';
                                                $color = 'text-yellow-600';
                                            } else {
                                                $label = 'Industri';
                                                $color = 'text-red-600';
                                            }
                                        @endphp

                                        {{-- Data: Menampilkan opsi pilihan tarif --}}
                                        {{-- Logika Selected: Otomatis memilih opsi yang sesuai dengan ID tarif pelanggan saat ini --}}
                                        <option value="{{ $t->id }}" {{ $pelanggan->jenis_plg_id == $t->id ? 'selected' : '' }}>
                                            {{ $label }} — Rp {{ number_format($t->tarif_kwh, 0, ',', '.') }}/kWh (Beban: Rp {{ number_format($t->biaya_beban, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-6">
                            {{-- Eksekusi: Tombol submit untuk menjalankan proses update di server --}}
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 transition ease-in-out duration-150">
                                Simpan Perubahan Tarif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>