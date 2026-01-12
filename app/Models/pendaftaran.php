<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    //
    protected $fillable = [
        'nama',
        'jabatan',
        'nama_sekolah',
        'kategori_sekolah',
        'alamat_sekolah',
        'jalan',
        'rt_rw_desa_kelurahan',
        'kecamatan',
        'provinsi',
        'kabupaten_kota',
        'kode_pos',
        'npsn',
        'telepon',
        'fax',
        'email',
        'sesi_pembayaran',
    ];
}
