@php
    $showModal = $errors->any() && old('id') == $kos->id;
@endphp

<x-modal name="edit-kos-{{ $kos->id }}" :show="$showModal" focusable>
    <form method="post" action="{{ route('kos.update', $kos->id) }}" class="p-6">
        @csrf
        @method('put')
        
        <input type="hidden" name="id" value="{{ $kos->id }}">
        
        <h2 class="text-lg font-medium text-gray-900">Edit Data Kos: {{ $kos->nama_kos }}</h2>
        <p class="mt-1 text-sm text-gray-600">
            Pastikan skala 1-5 diisi dengan benar.
        </p>

        @if ($errors->any() && old('id') == $kos->id)
            <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <strong>Perhatian:</strong> Terdapat kesalahan input.
            </div>
        @endif

        {{-- 1. Nama Kos --}}
        <div class="mt-4">
            <x-input-label for="edit_nama_kos_{{ $kos->id }}" :value="__('Nama Kos')" />
            <x-text-input 
                id="edit_nama_kos_{{ $kos->id }}" 
                name="nama_kos" 
                type="text" 
                class="mt-1 block w-full" 
                value="{{ old('nama_kos', $kos->nama_kos) }}" 
                required 
            />
            <x-input-error :messages="$errors->get('nama_kos')" class="mt-2" />
        </div>
        
        {{-- Grup Input Kriteria (Skala 1 - 5) --}}
        <div class="mt-4 grid grid-cols-2 gap-4">
            
            {{-- 2. Harga (C1) - COST: Nilai 5 = Murah --}}
            <div>
                <x-input-label for="edit_harga_{{ $kos->id }}" :value="__('Skor Harga (5=Murah, 1=Mahal)')" />
                <x-text-input 
                    id="edit_harga_{{ $kos->id }}" 
                    name="harga" 
                    type="number" 
                    step="1" 
                    min="1" max="5" 
                    class="mt-1 block w-full" 
                    value="{{ old('harga', $kos->harga) }}" 
                    required 
                />
                <x-input-error :messages="$errors->get('harga')" class="mt-2" />
            </div>
            
            {{-- 3. Jarak (C2) - BENEFIT: Nilai 5 = Dekat --}}
            <div>
                <x-input-label for="edit_jarak_{{ $kos->id }}" :value="__('Skor Jarak (5=Sangat Dekat, 1=Sangat Jauh)')" />
                <x-text-input 
                    id="edit_jarak_{{ $kos->id }}" 
                    name="jarak" 
                    type="number" 
                    step="1" 
                    min="1" max="5" 
                    class="mt-1 block w-full" 
                    value="{{ old('jarak', $kos->jarak) }}" 
                    required 
                />
                <x-input-error :messages="$errors->get('jarak')" class="mt-2" />
            </div>
            
            {{-- 4. Fasilitas (C3) - BENEFIT: Nilai 5 = Lengkap --}}
            <div>
                <x-input-label for="edit_fasilitas_{{ $kos->id }}" :value="__('Skor Fasilitas (5=Sangat Lengkap, 1=Kurang Lengkap)')" />
                <x-text-input 
                    id="edit_fasilitas_{{ $kos->id }}" 
                    name="fasilitas" 
                    type="number" 
                    step="1" 
                    min="1" max="5" 
                    class="mt-1 block w-full" 
                    value="{{ old('fasilitas', $kos->fasilitas) }}" 
                    required 
                />
                <x-input-error :messages="$errors->get('fasilitas')" class="mt-2" />
            </div>
            
            {{-- 5. Keamanan (C4) - BENEFIT: Nilai 5 = Aman --}}
            <div>
                <x-input-label for="edit_keamanan_{{ $kos->id }}" :value="__('Skor Keamanan (5=Sangat Aman, 1=Tidak Aman)')" />
                <x-text-input 
                    id="edit_keamanan_{{ $kos->id }}" 
                    name="keamanan" 
                    type="number" 
                    step="1" 
                    min="1" max="5" 
                    class="mt-1 block w-full" 
                    value="{{ old('keamanan', $kos->keamanan) }}" 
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
                {{ __('Simpan Perubahan') }}
            </x-primary-button>
        </div>
    </form>
</x-modal>