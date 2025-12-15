<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;

class KosController extends Controller
{
    // --- 1. Fungsi Dashboard (Akses oleh semua user terautentikasi) ---
    public function dashboard()
    {
        $semuaKos = Kos::all();
        $totalKos = $semuaKos->count();
        
        $avgData = [
            'harga' => $semuaKos->avg('harga') ?? 0,
            'jarak' => $semuaKos->avg('jarak') ?? 0,
            'fasilitas' => $semuaKos->avg('fasilitas') ?? 0,
            'keamanan' => $semuaKos->avg('keamanan') ?? 0,
        ];

        return view('dashboard', compact('semuaKos', 'totalKos', 'avgData'));
    }

    // --- 2. Index (Tampilan CRUD Kos - Hanya Admin) ---
    public function index()
    {
        $semuaKos = Kos::all();
        return view('kos.index', compact('semuaKos'));
    }

    // --- 3. Store (Menambah Data Kos) ---
    public function store(Request $request)
    {
        // Validasi Input (Skala 1 sampai 5)
        $validatedData = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'harga' => 'required|numeric|min:1|max:5', 
            'jarak' => 'required|numeric|min:1|max:5',
            'fasilitas' => 'required|numeric|min:1|max:5',
            'keamanan' => 'required|numeric|min:1|max:5',
        ]);

        // FIX: Hanya menggunakan data yang divalidasi ($validatedData) 
        // untuk mencegah Mass Assignment Exception.
        Kos::create($validatedData); 
        
        return redirect()->route('kos.index')->with('success', 'Data kos baru berhasil ditambahkan.');
    }

    // --- 4. Update (Memperbarui Data Kos) ---
    public function update(Request $request, $id)
    {
        // Tambahkan ID kos yang sedang diedit ke session flash
        // Ini digunakan oleh view (edit-modal) untuk menentukan modal mana yang harus terbuka 
        // jika validasi gagal.
        $request->session()->flash('id_kos_saat_edit', $id);
        
        // 1. Validasi Input (Konsisten menggunakan skala 1 sampai 5)
        $validatedData = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'harga' => 'required|numeric|min:1|max:5',
            'jarak' => 'required|numeric|min:1|max:5',
            'fasilitas' => 'required|numeric|min:1|max:5',
            'keamanan' => 'required|numeric|min:1|max:5',
        ]);
        
        $kos = Kos::findOrFail($id);
        
        // FIX: Menggunakan data yang divalidasi untuk update.
        $kos->update($validatedData);

        // Setelah berhasil update, hapus id_kos_saat_edit dari session
        $request->session()->forget('id_kos_saat_edit');

        return redirect()->route('kos.index')->with('success', 'Data kos berhasil diperbarui.');
    }

    // --- 5. Destroy (Menghapus Data Kos) ---
    public function destroy($id)
    {
        $kos = Kos::findOrFail($id);
        $kos->delete(); 
        
        return redirect()->route('kos.index')->with('success', 'Data kos berhasil dihapus.');
    }
}