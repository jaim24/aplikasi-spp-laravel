<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Menampilkan halaman utama daftar guru.
     */
    public function index()
    {
        $guru = Guru::latest()->paginate(10);
        return view('guru.index', compact('guru'));
    }

    /**
     * Menampilkan formulir untuk menambah data guru baru.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Menyimpan data guru baru ke dalam database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nip' => 'required|unique:guru,nip',
            'nama_lengkap' => 'required',
            'jabatan' => 'required',
            'no_telepon' => 'required',
        ]);

        // Simpan data ke database
        Guru::create($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('guru.index')
                         ->with('success', 'Guru baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit data guru.
     */
    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    /**
     * Memperbarui data guru di dalam database.
     */
    public function update(Request $request, Guru $guru)
    {
        // Validasi input
        $request->validate([
            'nip' => 'required|unique:guru,nip,' . $guru->id,
            'nama_lengkap' => 'required',
            'jabatan' => 'required',
            'no_telepon' => 'required',
        ]);

        // Update data di database
        $guru->update($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Menghapus data guru dari database.
     */
    public function destroy(Guru $guru)
    {
        // Hapus data
        $guru->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil dihapus.');
    }
}