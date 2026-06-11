<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailFurniture extends Model
{
    protected $table = 'detail_furniture';
    protected $primaryKey = 'id_detailF';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'warna',
        'tempatF',
        'id_aset'
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
