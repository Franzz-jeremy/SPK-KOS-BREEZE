<?php

namespace Database\Seeders;

use App\Models\Kos;
use Illuminate\Database\Seeder;

class KosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Kos untuk Uji Coba SPK
        // Nilai (1-5):
        // Harga: 1 (Murah) - 5 (Mahal)
        // Jarak: 1 (Jauh) - 5 (Dekat)
        // Fasilitas: 1 (Minimal) - 5 (Lengkap)
        // Keamanan: 1 (Kurang) - 5 (Sangat Aman)

        $dataKos = [
            [
                'nama_kos' => 'Kos Maju Jaya', 
                'harga' => 3, 
                'jarak' => 5, 
                'fasilitas' => 4, 
                'keamanan' => 5,
            ],
            [
                'nama_kos' => 'Kos Bintang Lima', 
                'harga' => 5, 
                'jarak' => 4, 
                'fasilitas' => 5, 
                'keamanan' => 3,
            ],
            [
                'nama_kos' => 'Kos Sederhana', 
                'harga' => 1, 
                'jarak' => 2, 
                'fasilitas' => 2, 
                'keamanan' => 4,
            ],
            [
                'nama_kos' => 'Kos Dekat Kampus', 
                'harga' => 4, 
                'jarak' => 5, 
                'fasilitas' => 3, 
                'keamanan' => 4,
            ],
        ];

        foreach ($dataKos as $kos) {
            Kos::create($kos);
        }
    }
}