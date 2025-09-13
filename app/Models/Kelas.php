<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit
    protected $table = 'kelas';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kelas',
        'guru_id', // Foreign key untuk wali kelas
    ];

    /**
     * Mendefinisikan hubungan "belongsTo" ke model Guru.
     * Satu kelas hanya memiliki satu wali kelas.
     */
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
