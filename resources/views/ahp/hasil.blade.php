<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Langkah 2: Hasil Rekomendasi Kos Terbaik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">
                
                <h3 class="text-3xl font-extrabold text-indigo-700 mb-6 border-b pb-2">🎉 REKOMENDASI TERBAIK</h3>
                
                {{-- KONTROL KONSISTENSI (CR) --}}
                @if ($cr <= 0.1)
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8" role="alert">
                        <p class="font-bold">✅ Perhitungan Konsisten!</p>
                        <p>Consistency Ratio (CR) Anda adalah **{{ number_format($cr, 4) }}** (Di bawah ambang batas 0.1). Hasil rekomendasi ini **Valid**.</p>
                    </div>
                @else
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8" role="alert">
                        <p class="font-bold">⚠️ Perhitungan Tidak Konsisten!</p>
                        <p>Consistency Ratio (CR) Anda adalah **{{ number_format($cr, 4) }}** (Melebihi ambang batas 0.1). Hasil ini **diragukan validitasnya**. Disarankan kembali dan **menyesuaikan perbandingan kriteria** agar hasil lebih akurat.</p>
                        <a href="{{ route('ahp.index') }}" class="text-red-700 underline font-bold mt-2 inline-block">Kembali untuk Perbaikan</a>
                    </div>
                @endif
                {{-- END KONTROL CR --}}


                {{-- DETAIL BOBOT KRITERIA & GRAFIK --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                    
                    {{-- 1. BAGIAN DATA BOBOT --}}
                    <div class="p-6 bg-gray-50 rounded-lg">
                        <h4 class="font-bold text-xl mb-3 text-gray-800">Bobot Kriteria Sesuai Prioritas Anda:</h4>
                        <ul class="grid grid-cols-2 gap-4 text-sm font-medium">
                            <li class="p-3 bg-white rounded shadow-sm">
                                Harga: <span class="text-indigo-600 font-bold">{{ number_format($bobotKriteria[0], 4) }}</span>
                            </li>
                            <li class="p-3 bg-white rounded shadow-sm">
                                Jarak: <span class="text-indigo-600 font-bold">{{ number_format($bobotKriteria[1], 4) }}</span>
                            </li>
                            <li class="p-3 bg-white rounded shadow-sm">
                                Fasilitas: <span class="text-indigo-600 font-bold">{{ number_format($bobotKriteria[2], 4) }}</span>
                            </li>
                            <li class="p-3 bg-white rounded shadow-sm">
                                Keamanan: <span class="text-indigo-600 font-bold">{{ number_format($bobotKriteria[3], 4) }}</span>
                            </li>
                        </ul>
                    </div>
                    
                    {{-- 2. GRAFIK BOBOT KRITERIA --}}
                    <div class="p-6 bg-white rounded-lg shadow-md border">
                        <h4 class="font-bold text-xl mb-3 text-gray-800">Visualisasi Bobot Kriteria</h4>
                        <canvas id="kriteriaChart"></canvas>
                        
                    </div>
                </div>
                {{-- END DETAIL BOBOT & GRAFIK KRITERIA --}}
                
                <h4 class="font-bold text-xl mb-4 text-gray-800 border-t pt-4">Ranking Akhir Kos Terbaik:</h4>
                
                {{-- GRAFIK RANKING KOS --}}
                <div class="mb-10 p-6 bg-white rounded-lg shadow-md border">
                    <h4 class="font-bold text-xl mb-3 text-gray-800">Perbandingan Skor Akhir Kos (Skor V)</h4>
                    <canvas id="rankingChart"></canvas>
                    
                </div>
                {{-- END GRAFIK RANKING KOS --}}

                {{-- TABEL RANKING --}}
                <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-white uppercase bg-indigo-600">
                            <tr>
                                <th scope="col" class="py-3 px-6">Rank</th>
                                <th scope="col" class="py-3 px-6">Nama Kos</th>
                                <th scope="col" class="py-3 px-6">Skor Total (V)</th>
                                <th scope="col" class="py-3 px-6">Detail Skor Awal (1-5)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasilRanking as $index => $hasil)
                            <tr class="bg-white border-b {{ $index == 0 ? 'border-b-4 border-indigo-500 font-extrabold text-base' : '' }} hover:bg-gray-50">
                                <td class="py-4 px-6 text-center text-lg {{ $index == 0 ? 'text-indigo-700' : 'text-gray-900' }}">
                                    #{{ $index + 1 }}
                                </td>
                                <th scope="row" class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $hasil['nama'] }}
                                    @if($index == 0) 🥇 BEST CHOICE @endif
                                </th>
                                <td class="py-4 px-6 text-gray-900 font-extrabold text-lg">
                                    {{ number_format($hasil['skor'], 4) }}
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-600">
                                    H: {{ $hasil['detail']['harga'] }} | J: {{ $hasil['detail']['jarak'] }} | F: {{ $hasil['detail']['fasilitas'] }} | K: {{ $hasil['detail']['keamanan'] }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- END TABEL RANKING --}}
                
                <div class="mt-8">
                    {{-- Tombol ini mengarah ke perbandingan kriteria AHP (Langkah 1) --}}
                    <a href="{{ route('ahp.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:text-gray-500 focus:outline-none focus:border-indigo-300 focus:ring focus:ring-indigo-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition">
                        Kembali ke Perbandingan AHP
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dari PHP
            const bobotKriteria = @json($bobotKriteria);
            const hasilRanking = @json($hasilRanking);

            // Kriteria Labels
            const kriteriaLabels = ['Harga', 'Jarak', 'Fasilitas', 'Keamanan'];
            
            // =========================================================
            // 1. CHART BOBOT KRITERIA
            // =========================================================
            const ctxKriteria = document.getElementById('kriteriaChart').getContext('2d');
            new Chart(ctxKriteria, {
                type: 'bar',
                data: {
                    labels: kriteriaLabels,
                    datasets: [{
                        label: 'Bobot Prioritas',
                        data: bobotKriteria,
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
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 1, 
                            title: {
                                display: true,
                                text: 'Bobot'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // =========================================================
            // 2. CHART RANKING KOS (Skor V)
            // =========================================================
            const kosLabels = hasilRanking.map(item => item.nama);
            const kosSkor = hasilRanking.map(item => item.skor);
            
            // Highlight kos terbaik
            const barColors = kosLabels.map((_, index) => index === 0 ? 'rgba(234, 88, 12, 0.9)' : 'rgba(59, 130, 246, 0.7)');

            const ctxRanking = document.getElementById('rankingChart').getContext('2d');
            new Chart(ctxRanking, {
                type: 'bar',
                data: {
                    labels: kosLabels,
                    datasets: [{
                        label: 'Skor Total (V)',
                        data: kosSkor,
                        backgroundColor: barColors,
                        borderColor: barColors.map(color => color.replace('0.7', '1').replace('0.9', '1')),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y', 
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Skor Total (V)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
    {{-- END SCRIPTS CHART.JS --}}
</x-app-layout>