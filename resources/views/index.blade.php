<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Data Mahasiswa</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('sukses'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('sukses') }}</div>
                @endif

                <a href="{{ route('mahasiswa.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Mahasiswa</a>

                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">NIM</th>
                            <th class="p-2 text-left">Nama</th>
                            <th class="p-2 text-left">Jurusan</th>
                            <th class="p-2 text-left">Angkatan</th>
                            <th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $mhs)
                        <tr class="border-b">
                            <td class="p-2">{{ $mhs->nim }}</td>
                            <td class="p-2">{{ $mhs->nama }}</td>
                            <td class="p-2">{{ $mhs->jurusan }}</td>
                            <td class="p-2">{{ $mhs->angkatan }}</td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-2 text-center">Data kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $mahasiswas->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>