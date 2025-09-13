@extends('layouts.app')

@section('header', 'Manajemen Data Kelas')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-700">Daftar Kelas</h2>
        <a href="{{ route('kelas.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Kelas Baru
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $message }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="w-1/12 text-left py-3 px-4 uppercase font-semibold text-sm">No</th>
                    <th class="w-5/12 text-left py-3 px-4 uppercase font-semibold text-sm">Nama Kelas</th>
                    <th class="w-5/12 text-left py-3 px-4 uppercase font-semibold text-sm">Wali Kelas</th>
                    <th class="w-1/12 text-center py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($kelas as $key => $item)
                    <tr class="border-b">
                        <td class="text-left py-3 px-4">{{ $kelas->firstItem() + $key }}</td>
                        <td class="text-left py-3 px-4">{{ $item->nama_kelas }}</td>
                        <td class="text-left py-3 px-4">{{ $item->waliKelas->nama_lengkap ?? 'Belum Ditugaskan' }}</td>
                        <td class="text-center py-3 px-4">
                            <a href="{{ route('kelas.edit', $item->id) }}" class="text-yellow-500 hover:text-yellow-700 mx-2">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">
                            <i class="fas fa-exclamation-circle mr-2"></i> Tidak ada data kelas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $kelas->links() }}
    </div>
</div>
@endsection