<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'jabatan',
        'no_telepon',
    ];

    /**
     * Mendefinisikan hubungan "hasOne" ke model Kelas.
     * Satu guru bisa menjadi wali kelas dari satu kelas.
     */
    public function kelas()
    {
        return $this->hasOne(Kelas::class);
    }
}
