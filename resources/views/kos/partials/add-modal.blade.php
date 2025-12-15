<x-modal name="tambah-kos" :show="$errors->any()" focusable>
    <form method="post" action="{{ route('kos.store') }}" class="p-6">
        @csrf
        
        <h2 class="text-lg font-medium text-gray-900 mb-4">
            {{ __('Tambah Data Kos Baru') }}
        </h2>
        
        @if ($errors->any())
            <div class="mb-4 text-sm font-medium text-red-600 bg-red-100 p-3 rounded">
                <strong>Data gagal ditambahkan:</strong> Periksa semua input.
            </div>
        @endif
        
        <div class="mt-4">
            <x-input-label for="nama_kos" :value="__('Nama Kos')" />
            <x-text-input id="nama_kos" name="nama_kos" type="text" class="mt-1 block w-full" :value="old('nama_kos')" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('nama_kos')" />
        </div>

        <div class="mt-4">
            <x-input-label for="harga" :value="__('Harga (Skala 1 - 5)')" />
            <x-text-input id="harga" name="harga" type="number" step="any" min="1" max="5" class="mt-1 block w-full" :value="old('harga')" required />
            <x-input-error class="mt-2" :messages="$errors->get('harga')" />
        </div>
        
        <div class="mt-4">
            <x-input-label for="jarak" :value="__('Jarak (Skala 1 - 5)')" />
            <x-text-input id="jarak" name="jarak" type="number" step="any" min="1" max="5" class="mt-1 block w-full" :value="old('jarak')" required />
            <x-input-error class="mt-2" :messages="$errors->get('jarak')" />
        </div>
        
        <div class="mt-4">
            <x-input-label for="fasilitas" :value="__('Fasilitas (Skala 1 - 5)')" />
            <x-text-input id="fasilitas" name="fasilitas" type="number" step="any" min="1" max="5" class="mt-1 block w-full" :value="old('fasilitas')" required />
            <x-input-error class="mt-2" :messages="$errors->get('fasilitas')" />
        </div>
        
        <div class="mt-4">
            <x-input-label for="keamanan" :value="__('Keamanan (Skala 1 - 5)')" />
            <x-text-input id="keamanan" name="keamanan" type="number" step="any" min="1" max="5" class="mt-1 block w-full" :value="old('keamanan')" required />
            <x-input-error class="mt-2" :messages="$errors->get('keamanan')" />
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