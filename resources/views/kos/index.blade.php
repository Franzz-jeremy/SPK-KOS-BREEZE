<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Data Kos (Alternatif SPK)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Daftar Alternatif Kos</h3>
                        <x-primary-button
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'add-kos')"
                        >
                            {{ __('Tambah Kos Baru') }}
                        </x-primary-button>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tabel Data Kos --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kos</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga (1-5)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jarak (1-5)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fasilitas (1-5)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keamanan (1-5)</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($semuaKos as $kos)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $kos->nama_kos }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $kos->harga }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $kos->jarak }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $kos->fasilitas }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $kos->keamanan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            {{-- Tombol Edit --}}
                                            <button 
                                                class="text-indigo-600 hover:text-indigo-900 mx-2"
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'edit-kos-{{ $kos->id }}')"
                                            >
                                                Edit
                                            </button>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('kos.destroy', $kos->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data kos {{ $kos->nama_kos }}?')" class="text-red-600 hover:text-red-900">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH KOS BARU --}}
    <x-modal name="add-kos" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('kos.store') }}" class="p-6">
            @csrf
            
            <h2 class="text-lg font-medium text-gray-900">Tambah Data Kos Baru</h2>
            <p class="mt-1 text-sm text-gray-600">
                Input nilai untuk setiap kriteria menggunakan skala 1 hingga 5.
            </p>

            {{-- Input Nama Kos --}}
            <div class="mt-4">
                <x-input-label for="nama_kos" :value="__('Nama Kos')" />
                <x-text-input 
                    id="nama_kos" 
                    name="nama_kos" 
                    type="text" 
                    class="mt-1 block w-full" 
                    value="{{ old('nama_kos') }}" 
                    required 
                />
                <x-input-error :messages="$errors->get('nama_kos')" class="mt-2" />
            </div>
            
            {{-- Grup Input Kriteria (Skala 1 - 5) --}}
            <div class="mt-4 grid grid-cols-2 gap-4">
                
                {{-- Harga (C1) - COST: Nilai 5 = Murah --}}
                <div>
                    <x-input-label for="harga" :value="__('Skor Harga (5=Murah, 1=Mahal)')" />
                    <x-text-input 
                        id="harga" 
                        name="harga" 
                        type="number" 
                        step="1" 
                        min="1" max="5" 
                        class="mt-1 block w-full" 
                        value="{{ old('harga') }}" 
                        required 
                    />
                    <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                </div>
                
                {{-- Jarak (C2) - BENEFIT: Nilai 5 = Dekat --}}
                <div>
                    <x-input-label for="jarak" :value="__('Skor Jarak (5=Sangat Dekat, 1=Sangat Jauh)')" />
                    <x-text-input 
                        id="jarak" 
                        name="jarak" 
                        type="number" 
                        step="1" 
                        min="1" max="5" 
                        class="mt-1 block w-full" 
                        value="{{ old('jarak') }}" 
                        required 
                    />
                    <x-input-error :messages="$errors->get('jarak')" class="mt-2" />
                </div>
                
                {{-- Fasilitas (C3) - BENEFIT: Nilai 5 = Lengkap --}}
                <div>
                    <x-input-label for="fasilitas" :value="__('Skor Fasilitas (5=Sangat Lengkap, 1=Kurang Lengkap)')" />
                    <x-text-input 
                        id="fasilitas" 
                        name="fasilitas" 
                        type="number" 
                        step="1" 
                        min="1" max="5" 
                        class="mt-1 block w-full" 
                        value="{{ old('fasilitas') }}" 
                        required 
                    />
                    <x-input-error :messages="$errors->get('fasilitas')" class="mt-2" />
                </div>
                
                {{-- Keamanan (C4) - BENEFIT: Nilai 5 = Aman --}}
                <div>
                    <x-input-label for="keamanan" :value="__('Skor Keamanan (5=Sangat Aman, 1=Tidak Aman)')" />
                    <x-text-input 
                        id="keamanan" 
                        name="keamanan" 
                        type="number" 
                        step="1" 
                        min="1" max="5" 
                        class="mt-1 block w-full" 
                        value="{{ old('keamanan') }}" 
                        required 
                    />
                    <x-input-error :messages="$errors->get('keamanan')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Simpan Data Kos') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    {{-- MODAL EDIT KOS (Looping) --}}
    @foreach ($semuaKos as $kos)
        @include('kos.partials.edit-modal', ['kos' => $kos])
    @endforeach

</x-app-layout>