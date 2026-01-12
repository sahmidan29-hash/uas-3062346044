<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id();

        // Identitas
        $table->string('nama');
        $table->string('jabatan');

        // Sekolah / Perguruan Tinggi
        $table->string('nama_sekolah');
        $table->string('kategori_sekolah');
        $table->text('alamat_sekolah');

        // Alamat Lengkap
        $table->string('jalan');
        $table->string('rt_rw_desa_kelurahan');
        $table->string('kecamatan');
        $table->string('provinsi');
        $table->string('kabupaten_kota');
        $table->string('kode_pos', 10);

        // Kontak & Legal
        $table->string('npsn')->nullable();
        $table->string('telepon');
        $table->string('fax')->nullable();
        $table->string('email')->unique();

        // Administrasi
        $table->string('sesi_pembayaran');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
