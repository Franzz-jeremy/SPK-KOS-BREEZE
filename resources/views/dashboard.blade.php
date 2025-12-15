<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Administrator SPK Kos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">
                
                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Data AHP Helper --}}
                @php
                    // Variabel $isDataReady, $kriteriaLabels, $bobotTerakhir, $crTerakhir sudah dikirim dari Controller
                    $kriteriaLabels = $kriteriaLabels ?? ['Harga', 'Jarak', 'Fasilitas', 'Keamanan'];
                    $crLimit = 0.10;
                    
                    // Logika tampilan kartu CR
                    $hasAHPResult = isset($crTerakhir) && $crTerakhir !== null && $crTerakhir > 0.00;

                    if ($hasAHPResult) {
                        $statusKonsisten = $crTerakhir <= $crLimit;
                        $crColor = $statusKonsisten ? 'green' : 'red';
                        $crMessage = $statusKonsisten ? 'KONSISTEN' : 'TIDAK KONSISTEN';
                    } else {
                        $crTerakhir = 0.00;
                        $crColor = 'gray';
                        $crMessage = 'BELUM ADA DATA';
                        $bobotTerakhir = $bobotTerakhir ?? array_fill(0, count($kriteriaLabels), 0.00); 
                        $rankingTop3 = $rankingTop3 ?? []; 
                    }
                @endphp

                <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b pb-2">Status Sistem & Data Master</h3>

                {{-- 1. KARTU STATISTIK UTAMA --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    
                    {{-- Card 1: Total Alternatif Kos --}}
                    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-9v9a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Alternatif Kos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalKos ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 2: Jumlah Kriteria --}}
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Jumlah Kriteria Analisis</p>
                                <p class="text-2xl font-bold text-gray-900">{{ count($kriteriaLabels) }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 3: Status CR Terakhir --}}
                    <div class="bg-{{ $crColor }}-50 border-l-4 border-{{ $crColor }}-500 p-4 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-{{ $crColor }}-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.001 12.001 0 0012 21a12.001 12.001 0 008.618-18.016z" />
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Consistency Ratio (CR)</p>
                                <p class="text-2xl font-bold text-gray-900">{{ number_format($crTerakhir, 4) }}</p>
                            </div>
                        </div>
                        <p class="text-xs font-semibold mt-1 text-{{ $crColor }}-700">Status: {{ $crMessage }}</p>
                    </div>

                    {{-- Card 4: Akses Anda --}}
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Akses Anda Saat Ini</p>
                                <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Mahasiswa' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b pb-2">Analisis Hasil AHP Terakhir</h3>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- 2. GRAFIK BOBOT KRITERIA (BAR CHART) --}}
                    {{-- !!! PERBAIKAN DITERAPKAN DI SINI: Conditional Rendering menggunakan $isDataReady !!! --}}
                    <div class="lg:col-span-2 bg-gray-50 p-6 rounded-lg shadow-md h-96">
                        <h4 class="font-bold text-lg mb-4">Bobot Kriteria AHP Terakhir (Prioritas Pengguna)</h4>
                        <p class="text-sm text-gray-600 mb-4">Grafik batang ini menunjukkan tingkat kepentingan relatif setiap kriteria berdasarkan perbandingan terakhir.</p>
                        
                        <div class="h-[calc(100%-80px)] flex items-center justify-center">
                            @if ($isDataReady)
                                <canvas id="bobotChart" class="w-full h-full"></canvas>
                            @else
                                <p class="text-gray-500 text-center font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0h6" />
                                    </svg>
                                    Belum ada hasil perhitungan AHP yang valid (CR > 0) untuk ditampilkan.
                                    <br>
                                    Silakan lakukan perhitungan di halaman AHP.
                                </p>
                            @endif
                        </div>
                        
                    </div>

                    {{-- 3. TABEL RANKING TOP 3 (NEW) --}}
                    <div class="lg:col-span-1 flex flex-col">
                        <div class="bg-indigo-100 p-6 rounded-lg shadow-md flex-grow mb-6">
                            <h5 class="font-bold text-xl mb-3 text-indigo-800">🥇 Ranking Kos Terbaik (Top 3)</h5>
                            
                            @if (count($rankingTop3) > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left text-gray-700">
                                        <thead class="text-xs text-white uppercase bg-indigo-600">
                                            <tr>
                                                <th scope="col" class="py-2 px-4">Rank</th>
                                                <th scope="col" class="py-2 px-4">Nama Kos</th>
                                                <th scope="col" class="py-2 px-4">Skor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rankingTop3 as $index => $hasil)
                                            <tr class="bg-white border-b hover:bg-gray-50 {{ $index == 0 ? 'font-semibold' : '' }}">
                                                <td class="py-3 px-4 text-center">#{{ $index + 1 }}</td>
                                                <td class="py-3 px-4">{{ $hasil['nama'] ?? 'Nama Kos' }}</td>
                                                <td class="py-3 px-4">{{ number_format($hasil['skor'] ?? 0, 4) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-sm text-indigo-700">Belum ada data hasil perhitungan AHP yang tersimpan.</p>
                            @endif

                            <div class="mt-4 text-center">
                                <a href="{{ route('ahp.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg w-full block text-center transition duration-150 ease-in-out">
                                    Mulai AHP / Lihat Hasil Lengkap
                                </a>
                            </div>
                        </div>
                        
                        {{-- Area Admin / Kelola Data --}}
                        @if (Auth::user()->role === 'admin')
                            <div class="bg-gray-800 text-white p-6 rounded-lg shadow-md">
                                <h5 class="font-bold text-xl mb-3">🛠️ Kelola Master Data</h5>
                                <p class="text-sm mb-4 opacity-80">Pastikan data kos-kosan sudah lengkap dan valid sebelum melakukan perhitungan.</p>
                                <a href="{{ route('kos.index') }}" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-lg w-full block text-center transition duration-150 ease-in-out">
                                    Kelola Data Kos
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- SCRIPTS CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pastikan data ada sebelum membuat chart
            const isDataReady = @json($isDataReady ?? false);
            const kriteriaLabels = @json($kriteriaLabels ?? []);
            const bobotData = @json($bobotTerakhir ?? []);

            if (isDataReady && bobotData && bobotData.length > 0) {
                // =========================================================
                // CHART BOBOT KRITERIA (BAR CHART)
                // =========================================================
                const ctxBobot = document.getElementById('bobotChart').getContext('2d');
                new Chart(ctxBobot, {
                    type: 'bar',
                    data: {
                        labels: kriteriaLabels,
                        datasets: [{
                            label: 'Bobot Prioritas',
                            data: bobotData,
                            backgroundColor: [
                                'rgba(79, 70, 229, 0.7)', 
                                'rgba(99, 102, 241, 0.7)', 
                                'rgba(129, 140, 248, 0.7)', 
                                'rgba(165, 180, 252, 0.7)' 
                            ],
                            borderColor: [
                                'rgba(79, 70, 229, 1)',
                                'rgba(99, 102, 241, 1)',
                                'rgba(129, 140, 248, 1)',
                                'rgba(165, 180, 252, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        // PENTING: maintainAspectRatio: false harus dipasangkan dengan height (h-96) di HTML
                        maintainAspectRatio: false, 
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 1, // Bobot selalu antara 0 dan 1
                                title: { display: true, text: 'Bobot' }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            } else {
                // Opsional: Log ke console jika data tidak siap
                console.log('Chart data is not ready to display. isDataReady:', isDataReady);
                console.log('Bobot Data:', bobotData);
            }
        });
    </script>
</x-app-layout>