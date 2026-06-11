<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaans';
    protected $primaryKey = 'id_pemeliharaan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tanggal_mulai',
        'tanggal_selesai',
        'biaya_pemeliharaan',
        'jenis_pemeliharaan',
        'foto_bukti', // Bisa nota atau foto pendukung lain
        'keterangan',
        'id_aset'
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
