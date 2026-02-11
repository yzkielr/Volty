<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Rincian Tagihan Listrik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg border-t-4 border-blue-500">
                <div class="p-8">
                    <div class="flex justify-between items-start border-b pb-6 mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">STRUK PEMBAYARAN</h3>
                            <p class="text-gray-500 text-sm">Periode: <span class="font-semibold">{{ $pemakaian->bulan }} {{ $pemakaian->tahun }}</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600 italic">VOLTY-APP</p>
                            <p class="text-xs text-gray-400">ID Transaksi: #{{ $pemakaian->id }}{{ date('Ymd') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div>
                            <p class="text-xs uppercase text-gray-400 font-bold">Nama Pelanggan</p>
                            <p class="text-gray-700 font-medium">{{ Auth::guard('pelanggan')->user()->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-gray-400 font-bold">Nomor Kontrol</p>
                            <p class="text-gray-700 font-medium">{{ $pemakaian->no_kontrol_id }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Meter Awal - Akhir</span>
                            <span class="font-mono text-gray-800">{{ $pemakaian->meter_awal }} - {{ $pemakaian->meter_akhir }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total Penggunaan</span>
                            <span class="font-semibold text-gray-800">{{ $pemakaian->meter_akhir - $pemakaian->meter_awal }} kWh</span>
                        </div>
                        <div class="flex justify-between text-sm border-t pt-2">
                            <span class="text-gray-600">Tarif per kWh</span>
                            <span class="text-gray-800">Rp {{ number_format($pemakaian->pelanggan->tarif->tarif_per_kwh ?? 0, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between border-t-2 border-dashed pt-4">
                            <span class="text-lg font-bold text-gray-800">Total Tagihan</span>
                            <span class="text-xl font-black text-blue-700">
                                Rp {{ number_format($pemakaian->biaya_pemakaian, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <a href="{{ route('pelanggan.dashboard') }}" class="text-sm text-blue-500 hover:text-blue-700 font-medium flex items-center">
                            &larr; Kembali ke Dashboard
                        </a>
                        
                        @if($pemakaian->is_status)
                            <span class="px-6 py-2 bg-green-100 text-green-700 rounded-full font-bold text-xs uppercase tracking-widest">
                                Lunas
                            </span>
                        @else
                            <span class="px-6 py-2 bg-red-100 text-red-700 rounded-full font-bold text-xs uppercase tracking-widest">
                                Belum Bayar
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <p class="text-center mt-6 text-xs text-gray-400">
                Simpan struk ini sebagai bukti penggunaan layanan listrik yang sah.
            </p>
        </div>
    </div>
</x-app-layout>