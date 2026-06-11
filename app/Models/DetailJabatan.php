<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJabatan extends Model
{
    protected $table = 'detail_jabatans';
    protected $primaryKey = 'id_detail_jabatan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tglMulai_jabatan',
        'tglSelesai_jabatan',
        'id_jabatan',
        'id_karyawan'
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
