<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus user lama (jika ada) untuk memastikan data bersih
        User::truncate(); 

        // 1. Create Admin User Baru
        User::create([
            'name' => 'Admin SPK Utama',
            'email' => 'admin@spk.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin', // HARUS HURUF KECIL
        ]);

        // 2. Create Regular User
        User::create([
            'name' => 'azis',
            'email' => 'azis@gmail.com',
            'password' => Hash::make('azis1234'), // Password: password
            'role' => 'user',
        ]);
        
        // 3. Panggil Seeder Kos
        $this->call(KosSeeder::class);
    }
}