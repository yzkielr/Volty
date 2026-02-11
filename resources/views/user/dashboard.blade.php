<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Dashboard Pelanggan') }}
            </h2>
            <div class="space-x-2">
                {{-- Tambahkan Link ke Menu Baru --}}
                <a href="{{ route('pelanggan.tarif.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-md text-sm transition">Ganti Tarif</a>
                <a href="{{ route('pelanggan.profil.edit') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm transition">Edit Profil</a>
            </div>
        </div>
    </x-slot>
        
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- Alert Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-500 text-white rounded-lg shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-500 text-white rounded-lg shadow">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Card Selamat Datang --}}
            <div class="mb-6 rounded-lg bg-green-100 p-6 shadow-md border-l-4 border-green-500 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-green-800">
                        Selamat Datang, {{ Auth::guard('pelanggan')->user()->name }}!
                    </h3>
                    <p class="mt-1 text-green-700">Nomor Kontrol: <strong>{{ Auth::guard('pelanggan')->user()->no_kontrol }}</strong></p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-green-600 uppercase font-bold">Tarif Saat Ini</p>
                    <p class="text-lg font-black text-green-800">{{ Auth::guard('pelanggan')->user()->tarif->golongan ?? '-' }}</p>
                </div>
            </div>

            {{-- Grafik --}}
            <div class="mb-6 rounded-lg bg-white p-6 shadow-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">Tren Pemakaian Listrik</h3>
                    <span class="text-sm text-gray-500">Data 6 Bulan Terakhir</span>
                </div>
                <div class="relative" style="height: 300px;">
                    <canvas id="usageChart"></canvas>
                </div>
            </div>

            {{-- Tabel Riwayat --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="mb-4 text-lg font-semibold border-b pb-2 text-gray-800">Riwayat Penggunaan Listrik</h3>
                
                @if($riwayat->isEmpty())
                    <p class="text-gray-500 italic">Belum ada data pemakaian.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Periode</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Detail Pemakaian</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($riwayat as $item)
                                    <tr class="hover:bg-gray-50 transition">
                                        {{-- KOLOM PERIODE: SUDAH DIPERBAIKI --}}
                                        <td class="px-4 py-4">
                                            <div class="font-bold text-gray-900 uppercase">
                                                {{ \Carbon\Carbon::create()->month($item->bulan)->translatedFormat('F') }} {{ $item->tahun }}
                                            </div>
                                            <div class="text-xs text-blue-600 font-bold">
                                                Rp {{ number_format($item->biaya_pemakaian, 0, ',', '.') }}
                                            </div>
                                        </td>

                                        {{-- KOLOM PEMAKAIAN --}}
                                        <td class="px-4 py-4 text-sm">
                                            <div class="text-gray-800 font-medium">
                                                {{ $item->meter_awal }} - {{ $item->meter_akhir }} 
                                                <span class="text-gray-500 ml-1">({{ $item->meter_akhir - $item->meter_awal }} kWh)</span>
                                            </div>
                                        </td>

                                        {{-- KOLOM STATUS --}}
                                        <td class="px-4 py-4 text-center">
                                            @if($item->is_status)
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase">Lunas</span>
                                            @else
                                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold uppercase">Belum Bayar</span>
                                            @endif
                                        </td>
                                        
                                        {{-- KOLOM AKSI --}}
                                        <td class="px-4 py-4 text-sm">
                                            <div class="flex flex-col items-center space-y-2">
                                                @if($item->is_status)
                                                    <a href="{{ route('pembayaran.receipt', $item->id) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-xs uppercase transition">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                                                        Download Struk
                                                    </a>
                                                @else
                                                    <form action="{{ route('pelanggan.bayar', $item->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran tagihan ini?')">
                                                        @csrf
                                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-md text-xs font-bold uppercase transition shadow-sm">
                                                            Bayar Sekarang
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="{{ route('pelanggan.tagihan.show', $item->id) }}" class="inline-flex items-center text-gray-500 hover:text-indigo-600 text-[10px] font-bold uppercase transition">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    Detail Tagihan
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Script Chart Tetap Sama --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('usageChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const rawData = @json($riwayat);
            const chartData = [...rawData].reverse(); 

            const labels = chartData.map(item => {
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                return months[item.bulan - 1] + ' ' + item.tahun;
            });
            const values = chartData.map(item => item.meter_akhir - item.meter_awal);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pemakaian (kWh)',
                        data: values,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
</x-app-layout>