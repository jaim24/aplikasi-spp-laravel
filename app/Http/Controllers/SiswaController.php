<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Menampilkan halaman utama daftar siswa.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $siswa = Siswa::latest()->paginate(10);
        return view('siswa.index', compact('siswa'));
    }

    /**
     * Menampilkan formulir untuk menambah data siswa baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Fungsi ini akan menampilkan file view 'siswa.create'
        return view('siswa.create');
    }

    /**
     * Menyimpan data siswa baru ke dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input sebelum disimpan
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn',
            'nama_lengkap' => 'required',
            'kelas' => 'required',
            'nama_wali' => 'required',
            'alamat' => 'required',
        ]);

        // Simpan data baru ke database
        Siswa::create($request->all());

        // Arahkan kembali ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('siswa.index')
                         ->with('success','Siswa baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function show(Siswa $siswa)
    {
        // Kita tidak menggunakan ini untuk sekarang, jadi arahkan ke index
        return redirect()->route('siswa.index');
    }

    /**
     * Menampilkan formulir untuk mengedit data siswa.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function edit(Siswa $siswa)
    {
        // Kode untuk halaman edit akan kita tambahkan nanti
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Memperbarui data siswa di dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Siswa $siswa)
    {
        // Kode untuk update data akan kita tambahkan nanti
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn,'.$siswa->id,
            'nama_lengkap' => 'required',
            'kelas' => 'required',
            'nama_wali' => 'required',
            'alamat' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')
                         ->with('success','Data siswa berhasil diperbarui.');
    }

    /**
     * Menghapus data siswa dari database.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Siswa $siswa)
    {
        // Kode untuk hapus data
        $siswa->delete();

        return redirect()->route('siswa.index')
                         ->with('success','Data siswa berhasil dihapus.');
    }
}  