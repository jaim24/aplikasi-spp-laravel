@extends('layouts.app')

@section('header', 'Edit Data Siswa')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-700">Formulir Edit Siswa</h2>
        <a href="{{ route('siswa.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong>Oops! Terjadi kesalahan:</strong>
            <ul class="mt-3 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulir utama untuk update data --}}
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" id="edit-form">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nisn" class="block text-sm font-medium text-gray-700">NISN</label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $siswa->nisn) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan NISN siswa" required>
            </div>
            <div>
                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan nama lengkap" required>
            </div>
            <div>
                <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Contoh: Kelas A" required>
            </div>
            <div>
                <label for="nama_wali" class="block text-sm font-medium text-gray-700">Nama Wali</label>
                <input type="text" name="nama_wali" id="nama_wali" value="{{ old('nama_wali', $siswa->nama_wali) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan nama orang tua/wali" required>
            </div>
            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan alamat lengkap siswa" required>{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>
        </div>
    </form>

    {{-- Area Tombol di bawah formulir --}}
    <div class="mt-6 pt-4 border-t flex justify-between items-center">
        {{-- Tombol Hapus dengan form dan konfirmasi pop-up --}}
        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini? Tindakan ini tidak dapat dibatalkan.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg flex items-center">
                <i class="fas fa-trash mr-2"></i> Hapus Data
            </button>
        </form>

        {{-- Tombol Perbarui yang terhubung ke form utama --}}
        <button type="submit" form="edit-form" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-sync-alt mr-2"></i> Perbarui Data
        </button>
    </div>
</div>
@endsection

