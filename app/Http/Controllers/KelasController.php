<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('waliKelas')->latest()->paginate(10);
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $guru = Guru::all();
        return view('kelas.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id' => 'required|exists:guru,id',
        ]);

        Kelas::create($request->all());

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas baru berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        $guru = Guru::all();
        // Laravel secara otomatis mengubah $kelas menjadi $kela
        // Kita akan tetap menggunakan variabel $kelas di view untuk konsistensi
        return view('kelas.edit', ['kelas' => $kela, 'guru' => $guru]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id' => 'required|exists:guru,id',
        ]);

        $kela->update($request->all());

        return redirect()->route('kelas.index')
                         ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('kelas.index')
                         ->with('success', 'Data kelas berhasil dihapus.');
    }
}
