<?php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AHPResult; 
use App\Models\Kos; 
use Illuminate\Support\Facades\Log; // Tambahkan ini untuk debugging

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Statis
        $kriteriaLabels = ['Harga', 'Jarak', 'Fasilitas', 'Keamanan'];
        
        // Asumsi Model Kos sudah ada
        $totalKos = Kos::count();

        // 2. Data Hasil AHP Terakhir
        // Mengambil hasil perhitungan AHP terbaru.
        // Gunakan 'calculated_at' jika ada, atau fallback ke 'created_at'
        $latestResult = AHPResult::orderBy('calculated_at', 'desc')->first(); 

        // Inisialisasi variabel untuk View
        $crTerakhir = 0.00;
        $bobotTerakhir = array_fill(0, count($kriteriaLabels), 0.00); // Default array nol
        $rankingTop3 = [];
        $isDataReady = false; // Flag utama untuk grafik

        if ($latestResult) {
            // SINKRONISASI DENGAN MODEL AHPResult
            $crTerakhir = $latestResult->cr_value; 
            $bobotFull = $latestResult->bobot_kriteria; 
            $rankingFull = $latestResult->ranking_hasil;

            // Memastikan data bobot ada dan valid (karena dicast 'array' di model, ini harusnya array/null)
            if (is_array($bobotFull) && count($bobotFull) > 0) {
                
                // PENTING: array_values() mengubah array asosiatif ['K1'=>0.3, ...] menjadi numerik [0.3, ...]
                $bobotTerakhir = array_values($bobotFull);
                
                // Cek apakah ada bobot yang riil (total > 0) dan CR telah dihitung
                if (array_sum($bobotTerakhir) > 0 && $crTerakhir > 0.00) {
                    $isDataReady = true;
                }
            }
            
            // Mengambil 3 ranking teratas
            if (is_array($rankingFull) && count($rankingFull) > 0) {
                $rankingTop3 = array_slice($rankingFull, 0, 3);
            }
        }
        
        // Tambahkan Log untuk verifikasi data di sisi server
        Log::info('Dashboard Data:', [
            'Latest CR' => $crTerakhir,
            'Bobot Array' => $bobotTerakhir,
            'isDataReady' => $isDataReady,
        ]);


        return view('dashboard', compact(
            'totalKos', 
            'kriteriaLabels',
            'crTerakhir', 
            'bobotTerakhir', 
            'rankingTop3', 
            'isDataReady' // Kirim flag ini ke View
        ));
    }
}