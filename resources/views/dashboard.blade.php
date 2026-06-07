<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Form Filter Kategori -->
            <form method="GET" action="{{ route('dashboard') }}" class="mb-4">
                <label for="kategori" class="mr-2">Pilih Kategori:</label>
                <select name="kategori" id="kategori" class="border rounded p-2">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategoriList as $item)
                        <option value="{{ $item }}" {{ $kategori == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded">
                    Cari
                </button>
            </form>

            <!-- Tabel UMKM -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="table-auto w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2">Nama UMKM</th>
                                <th class="px-4 py-2">Pemilik</th>
                                <th class="px-4 py-2">Jenis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($umkms as $umkm)
                                <tr>
                                    <td class="border px-4 py-2">{{ $umkm->Nama_umkm }}</td>
                                    <td class="border px-4 py-2">{{ $umkm->pemilik }}</td>
                                    <td class="border px-4 py-2">{{ $umkm->jenis }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-2">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
