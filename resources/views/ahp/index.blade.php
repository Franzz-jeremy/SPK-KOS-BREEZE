<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Langkah 1: Perbandingan Kriteria AHP') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">
                
                {{-- Tampilkan Error Validasi (Penting) --}}
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong>Perhatian:</strong> Terdapat kesalahan input. Mohon isi semua perbandingan dengan benar.
                    </div>
                @endif
                
                {{-- Tampilkan Error Konsistensi (Jika dikembalikan dari hasil) --}}
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong>Perhitungan Gagal:</strong> {{ session('error') }}
                        <p class="mt-2 text-sm">
                            **Saran:** Nilai ketidakkonsistenan Anda (CR) terlalu tinggi. Pastikan perbandingan bersifat **transitif**.
                        </p>
                    </div>
                @endif

                <h3 class="text-2xl font-bold text-gray-900 mb-4">Tentukan Prioritas Kriteria Anda</h3>
                <p class="text-gray-600 mb-6">Pilih nilai perbandingan untuk setiap pasangan kriteria di bawah ini, berdasarkan seberapa penting salah satu kriteria menurut Anda. Nilai yang Anda masukkan akan digunakan untuk menghitung bobot kriteria (Priority Vector).</p>
                
                {{-- ========================================================================= --}}
                {{-- TABEL SKALA INTENSITAS AHP (Skala Saaty) --}}
                {{-- ========================================================================= --}}
                <div class="mb-8 border p-4 rounded-lg bg-gray-50">
                    <h4 class="font-semibold text-lg mb-3 text-gray-800">Panduan Skala AHP (Skala Saaty)</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-3 py-2 text-left font-medium text-gray-700">Nilai (N)</th>
                                    <th class="px-3 py-2 text-left font-medium text-gray-700">Intensitas Kepentingan</th>
                                    <th class="px-3 py-2 text-left font-medium text-gray-700">Kebalikan (1/N)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr><td class="px-3 py-2 font-mono">1</td><td>Sama Penting</td><td class="px-3 py-2 font-mono">1</td></tr>
                                <tr><td class="px-3 py-2 font-mono">3</td><td>Sedikit Lebih Penting</td><td class="px-3 py-2 font-mono">1/3</td></tr>
                                <tr><td class="px-3 py-2 font-mono">5</td><td>Lebih Penting</td><td class="px-3 py-2 font-mono">1/5</td></tr>
                                <tr><td class="px-3 py-2 font-mono">7</td><td>Sangat Lebih Penting</td><td class="px-3 py-2 font-mono">1/7</td></tr>
                                <tr><td class="px-3 py-2 font-mono">9</td><td>Mutlak Lebih Penting</td><td class="px-3 py-2 font-mono">1/9</td></tr>
                                <tr><td class="px-3 py-2 font-mono">2, 4, 6, 8</td><td>Nilai Antara (Intermediate)</td><td class="px-3 py-2 font-mono">1/2, 1/4, 1/6, 1/8</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- ========================================================================= --}}
                
                <form method="POST" action="{{ route('ahp.process') }}">
                    @csrf
                    
                    {{-- DEFINISI SKALA UNTUK DROPDOWN --}}
                    @php
                        // Nilai perbandingan Saaty (N > 1)
                        $base_scales = [9, 8, 7, 6, 5, 4, 3, 2];
                        $ahp_options = [
                            (string)1 => '1 - Kedua kriteria Sama Penting', // Default
                        ];

                        foreach ($base_scales as $val) {
                            // C1 Lebih Penting dari C2 (Nilai N)
                            $description = match ($val) {
                                9 => 'Mutlak Lebih Penting',
                                7 => 'Sangat Lebih Penting',
                                5 => 'Lebih Penting',
                                3 => 'Sedikit Lebih Penting',
                                default => 'Nilai Antara',
                            };
                            $ahp_options[(string)$val] = "({$val}) - {$description}";

                            // C2 Lebih Penting dari C1 (Nilai 1/N)
                            $actual_value = 1 / $val;
                            $display_value = '1/' . $val;

                            $ahp_options[(string)$actual_value] = "({$display_value}) - {$description}";
                        }
                        
                        // Urutkan nilai dalam $ahp_options dari yang terkecil (1/9) ke terbesar (9)
                        uksort($ahp_options, function($a, $b) {
                            return (float)$a <=> (float)$b;
                        });
                        
                    @endphp

                    {{-- LOOPING PERBANDINGAN BERPASANGAN --}}
                    @foreach ($pairs as $pair)
                        @php
                            $c1 = $pair['criteria1'];
                            $c2 = $pair['criteria2'];
                            $name = $c1 . '_' . $c2;
                            $label1 = $pair['label1'];
                            $label2 = $pair['label2'];

                            // Ambil nilai lama untuk 'selected'
                            $old_value = old($name);
                            // Set nilai default jika tidak ada old_value (gunakan nilai 1)
                            $default_selected = ($old_value !== null) ? (string)$old_value : (string)1;
                            
                        @endphp
                        
                        <div class="border p-6 rounded-lg mb-6 bg-gray-100 shadow-sm">
                            <label for="{{ $name }}" class="block font-semibold text-lg text-gray-900 mb-2">
                                Pilih Tingkat Kepentingan: **{{ $label1 }}** vs **{{ $label2 }}**
                            </label>

                            <select id="{{ $name }}" 
                                    name="{{ $name }}" 
                                    required 
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                
                                @foreach ($ahp_options as $value => $description)
                                    @php
                                        // Tentukan apakah nilai ini harus dipilih. 
                                        $isSelected = false;
                                        if ($value == $default_selected) {
                                            $isSelected = true;
                                        } elseif (strpos($value, '/') !== false || (float)$value < 1) {
                                            // Handling pecahan/float comparison
                                            $numeric_value = (float)$value;
                                            if ($old_value !== null && abs((float)$old_value - $numeric_value) < 0.000001) {
                                                $isSelected = true;
                                            }
                                        }

                                        // Menyesuaikan label tampilan untuk kejelasan:
                                        if ((float)$value > 1) {
                                            $display_label = "{$label1} {$description} dari {$label2}";
                                        } elseif ((float)$value < 1) {
                                            $display_label = "{$label2} {$description} dari {$label1}";
                                        } else {
                                            $display_label = $description; // Sama Penting
                                        }
                                        
                                    @endphp
                                    <option 
                                        value="{{ $value }}" 
                                        {{ $isSelected ? 'selected' : '' }}
                                    >
                                        {{ $display_label }}
                                    </option>
                                @endforeach
                                
                            </select>
                            
                            @error($name)
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="mt-8 pt-4 border-t">
                        <x-primary-button type="submit">
                            {{ __('Lanjutkan ke Perhitungan Bobot Kriteria') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>