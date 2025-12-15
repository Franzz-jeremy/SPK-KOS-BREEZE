<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos; // Asumsi Anda memiliki Model Kos
use App\Models\AHPResult; // WAJIB: Impor Model AHPResult Anda
use Illuminate\Support\Facades\Log; // Untuk logging error

class AHPController extends Controller
{
    // Kriteria dan pasangan perbandingan
    protected $kriteria = [
        'harga' => 'Harga', 
        'jarak' => 'Jarak', 
        'fasilitas' => 'Fasilitas', 
        'keamanan' => 'Keamanan'
    ];
    
    // Daftar Random Index (RI) untuk n=4
    protected $ri = [0, 0, 0.58, 0.90, 1.12, 1.24]; 
    protected $crLimit = 0.10; // Batas Konsistensi Ratio

    public function index()
    {
        // Mendapatkan hasil AHP terakhir untuk ditampilkan
        $lastResult = AHPResult::orderBy('calculated_at', 'desc')->first();
        
        $kriteriaKeys = array_keys($this->kriteria);
        $pairs = [];
        $n = count($kriteriaKeys);
        
        // Membuat pasangan perbandingan berpasangan
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $c1 = $kriteriaKeys[$i];
                $c2 = $kriteriaKeys[$j];
                
                $pairs[] = [
                    'criteria1' => $c1,
                    'criteria2' => $c2,
                    'label1' => $this->kriteria[$c1],
                    'label2' => $this->kriteria[$c2],
                ];
            }
        }
        
        return view('ahp.index', [
            'kriteria' => $this->kriteria,
            'pairs' => $pairs,
            'lastResult' => $lastResult, // Kirim hasil terakhir
        ]);
    }

    public function processComparison(Request $request)
    {
        // 1. Validasi Input 
        $kriteriaKeys = array_keys($this->kriteria);
        $rules = [];
        for ($i = 0; $i < count($kriteriaKeys); $i++) {
            for ($j = $i + 1; $j < count($kriteriaKeys); $j++) {
                $name = $kriteriaKeys[$i] . '_' . $kriteriaKeys[$j];
                $rules[$name] = 'required|numeric';
            }
        }
        $request->validate($rules);
        
        $inputs = $request->except('_token');
        $n = count($kriteriaKeys);

        // 2. LOGIKA PERHITUNGAN AHP
        $matrixA = $this->buildComparisonMatrix($kriteriaKeys, $inputs);
        $bobotNumerik = $this->calculatePriorityVector($matrixA, $n);
        $bobotKriteria = array_combine($kriteriaKeys, $bobotNumerik); 
        $lambdaMax = $this->calculateLambdaMax($matrixA, $bobotNumerik, $n);
        $ci = ($lambdaMax - $n) / ($n - 1);
        $riValue = $this->ri[$n] ?? 0;
        $cr = ($riValue != 0) ? $ci / $riValue : 0; 
        
        // 3. PERHITUNGAN RANKING
        $semuaKos = Kos::all(); 
        $hasilRanking = $this->calculateFinalRanking($semuaKos, $bobotNumerik);
        usort($hasilRanking, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        // 4. PENYIMPANAN DATA DAN VALIDASI CR
        if ($cr > $this->crLimit) {
            $message = 'Perhatian! Perhitungan berhasil, namun Consistency Ratio (CR) melebihi batas ' . $this->crLimit . ' (' . number_format($cr, 4) . '). Silakan revisi perbandingan Anda.';
            $alertType = 'error';
        } else {
            $message = 'Perhitungan AHP berhasil. Hasil bobot kriteria telah disimpan!';
            $alertType = 'success';
        }
        
        try {
            AHPResult::create([
                'cr_value' => $cr,
                'bobot_kriteria' => $bobotKriteria,
                'ranking_hasil' => $hasilRanking,
                'calculated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('AHP Save Error: ' . $e->getMessage());
            return redirect()->route('ahp.index')->with('error', 
                'Terjadi kesalahan saat menyimpan hasil perhitungan. Cek log server.'
            );
        }

        // 5. REDIRECT KE HALAMAN HASIL (ahp.result)
        // INI SUDAH DIKOREKSI AGAR MENGARAH KE TAMPILAN HASIL LENGKAP
        return redirect()->route('ahp.result')->with($alertType, $message); 
    }
    
    /**
     * Menampilkan hasil akhir AHP dan ranking kos.
     * Method ini diperlukan karena Anda mendefinisikan rute ahp.result.
     */
    public function result()
    {
        // Ambil hasil perhitungan AHP terbaru dari database
        $latestResult = AHPResult::orderBy('calculated_at', 'desc')->first();
        
        // Cek jika data hasil AHP tidak ada (walaupun seharusnya sudah ada setelah processComparison)
        if (!$latestResult) {
            return redirect()->route('ahp.index')->with('error', 'Belum ada hasil perhitungan AHP yang tersimpan. Silakan lakukan perhitungan AHP terlebih dahulu.');
        }

        // Data yang dikirim ke View:
        $bobotKriteriaArray = $latestResult->bobot_kriteria; 
        $hasilRanking = $latestResult->ranking_hasil;   
        $cr = $latestResult->cr_value;                   
        
        // Catatan: Jika Anda menggunakan bobotKriteria[0], bobotKriteria[1], dst. di view Anda, 
        // pastikan bobotKriteria diubah menjadi array index numerik.
        // Asumsi Bobot Kriteria yang tersimpan adalah: {"harga":0.x, "jarak":0.y, ...}
        // Kita ubah ke array numerik agar sesuai dengan view Anda:
        $bobotKriteria = array_values($bobotKriteriaArray); // Ambil nilainya saja (0.x, 0.y, 0.z, 0.a)

        // View: resources/views/ahp/result.blade.php
        return view('ahp.hasil', compact('bobotKriteria', 'hasilRanking', 'cr'));
    }

    // =======================================================
    // FUNGSI HELPER
    // =======================================================
    
    private function buildComparisonMatrix(array $keys, array $inputs): array
    {
        $n = count($keys);
        $matrix = array_fill(0, $n, array_fill(0, $n, 0));

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i == $j) {
                    $matrix[$i][$j] = 1;
                } elseif ($i < $j) {
                    $key = $keys[$i] . '_' . $keys[$j];
                    $value = (float) ($inputs[$key] ?? 1); 
                    $matrix[$i][$j] = $value;
                    $matrix[$j][$i] = 1 / $value;
                }
            }
        }
        return $matrix;
    }

    private function calculatePriorityVector(array $matrixA, int $n): array
    {
        $colSums = array_fill(0, $n, 0.0);
        
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrixA[$i][$j];
            }
        }

        $priorityVector = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($colSums[$j] != 0) {
                    $priorityVector[$i] += $matrixA[$i][$j] / $colSums[$j];
                }
            }
            $priorityVector[$i] /= $n;
        }

        return $priorityVector;
    }

    private function calculateLambdaMax(array $matrixA, array $bobotNumerik, int $n): float
    {
        $Aw = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $Aw[$i] += $matrixA[$i][$j] * $bobotNumerik[$j];
            }
        }

        $lambdaMaxSum = 0.0;
        $count = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($bobotNumerik[$i] != 0) { 
                $lambdaMaxSum += $Aw[$i] / $bobotNumerik[$i];
                $count++;
            }
        }
        
        return ($count > 0) ? $lambdaMaxSum / $count : (float)$n; 
    }

    private function calculateFinalRanking($semuaKos, $bobotNumerik): array
    {
        $ranking = [];
        $kriteriaKeys = array_keys($this->kriteria);

        $minMaxValues = [];
        foreach ($kriteriaKeys as $key) {
            // Nilai minimal dan maksimal dari data kos yang ada
            $minMaxValues[$key]['min'] = $semuaKos->min($key) ?: 1;
            $minMaxValues[$key]['max'] = $semuaKos->max($key) ?: 5;
        }

        $tipeKriteria = ['harga' => 'cost', 'jarak' => 'benefit', 'fasilitas' => 'benefit', 'keamanan' => 'benefit'];
        
        foreach ($semuaKos as $index => $kos) {
            $skorTotal = 0.0;
            
            foreach ($kriteriaKeys as $i => $key) {
                $value = (float) $kos->{$key};
                $w = (float) $bobotNumerik[$i]; 
                $min = $minMaxValues[$key]['min'];
                $max = $minMaxValues[$key]['max'];
                $tipe = $tipeKriteria[$key];
                
                // Normalisasi (Min-Max Normalization)
                if ($max == $min || ($max - $min) == 0) {
                    $normValue = 1; 
                } elseif ($tipe == 'benefit') {
                    $normValue = ($value - $min) / ($max - $min);
                } else { // 'cost' (untuk harga, semakin kecil semakin baik)
                    $normValue = ($max - $value) / ($max - $min);
                }
                
                // WSM (Weighted Sum Model)
                $skorTotal += $w * $normValue;
            }

            $ranking[] = [
                'nama' => $kos->nama_kos,
                'skor' => $skorTotal,
                'detail' => $kos,
            ];
        }

        return $ranking;
    }
}