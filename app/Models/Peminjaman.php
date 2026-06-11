<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamen';
    protected $primaryKey = 'id_peminjaman';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nomor_surat',
        'tgl_pembuatan',        // Tanggal peminjaman dibuat
        'tgl_pinjam',           // Tanggal mulai pinjam
        'tgl_batas',            // Tanggal selesai pinjam
        'tgl_kembali',          // Tanggal aset dikembalikan
        'alasan',
        'status_peminjaman',
        'foto_bukti',           // Foto pendukung
        'terlambat',            // Cek status peminjaman terlambat atau tidak
        'id_aset',
        'id_karyawan'
    ];

    // Mengubah tipe data string jadi date (Carbon)
    protected $casts = [
        'tgl_batas'   => 'date',
        'tgl_kembali' => 'date',
    ];

    // Hitung tanggal terlambat (H+...)
    public function getHPlusAttribute()
    {
        if (is_null($this->tgl_batas)) {
            return null;
        }

        $tglBatas = $this->tgl_batas->startOfDay();

        $tglAcuan = $this->tgl_kembali
            ? $this->tgl_kembali->startOfDay()
            : now()->startOfDay();

        if ($tglAcuan->lte($tglBatas)) {
            return null;
        }

        return $tglBatas->diffInDays($tglAcuan);
    }

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
    
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
