<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Perintah untuk MENGUBAH tabel siswa
        Schema::table('siswa', function (Blueprint $table) {
            // Tambahkan kolom 'nama_wali' setelah kolom 'kelas'
            $table->string('nama_wali')->after('kelas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Perintah ini akan dijalankan jika kita melakukan rollback
        Schema::table('siswa', function (Blueprint $table) {
            // Hapus kolom 'nama_wali'
            $table->dropColumn('nama_wali');
        });
    }
};