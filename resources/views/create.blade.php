<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Mahasiswa</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label>NIM</label>
                        <input type="text" name="nim" class="w-full border rounded p-2" value="{{ old('nim') }}">
                        @error('nim') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Nama</label>
                        <input type="text" name="nama" class="w-full border rounded p-2" value="{{ old('nama') }}">
                        @error('nama') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="w-full border rounded p-2" value="{{ old('jurusan') }}">
                        @error('jurusan') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Angkatan</label>
                        <input type="text" name="angkatan" class="w-full border rounded p-2" value="{{ old('angkatan') }}">
                        @error('angkatan') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Alamat</label>
                        <textarea name="alamat" class="w-full border rounded p-2">{{ old('alamat') }}</textarea>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                    <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>