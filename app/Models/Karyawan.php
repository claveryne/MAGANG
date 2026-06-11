<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';
    protected $primaryKey = 'id_karyawan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nik_karyawan',
        'nama_karyawan',
        'foto_karyawan',
        'tmptLahir_karyawan',
        'tglLahir_karyawan',
        'noTelp_karyawan',
        'email_karyawan',
        'alamatKTP_karyawan',   // Alamat KTP
        'alamatDOM_karyawan',   // Alamat domisili
        'gender_karyawan',
        'agama_karyawan',
        'status_karyawan',
        'tglMasuk_karyawan',
        'tglKeluar_karyawan'
    ];

    public function detail() // Relasi ke detail jabatan
    {
        return $this->hasMany(DetailJabatan::class, 'id_karyawan', 'id_karyawan');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function user() // Relasi ke tabel users untuk integrasi email login
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
