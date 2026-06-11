<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatans';
    protected $primaryKey = 'id_jabatan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_jabatan'
    ];

    public function detail() // Relasi ke detail jabatan
    {
        return $this->hasMany(DetailJabatan::class, 'id_jabatan', 'id_jabatan');
    }
}
