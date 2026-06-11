<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $table = 'asets';
    protected $primaryKey = 'id_aset';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'no_aset',
        'nama_aset',
        'foto_aset',
        'jenis_aset',
        'merk',
        'serial_number',
        'pemakaian_aset',   // Dalam atau luar
        'asal_aset',        // Lokasi beli
        'hargaBeli_aset',
        'golongan_aset',    // Hanya bisa 1-4
        'umur_manfaat',     // Sesuai golongan
        'depresiasi_aset',  // Hasil perhitungan depresiasi
        'hargaJual_aset',
        'tglBeli_aset',
        'status_aset',
        'keterangan'
    ];

    public function detaile()   // Elektronik
    {
        return $this->hasOne(DetailElectronic::class, 'id_aset', 'id_aset');
    }

    public function detailf()   // Furniture
    {
        return $this->hasOne(DetailFurniture::class, 'id_aset', 'id_aset');
    }

    public function detailh()   // Hardware
    {
        return $this->hasOne(DetailHardware::class, 'id_aset', 'id_aset');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    // Khusus pemeliharaan bagian dropdown nama aset
    public function peminjamanAktif()
    {
        return $this->hasOne(Peminjaman::class, 'id_aset', 'id_aset')
            ->where('status_peminjaman', 'Disetujui')
            ->whereNull('tgl_kembali');
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class, 'id_pemeliharaan', 'id_pemeliharaan');
    }

}
