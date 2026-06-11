<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailHardware extends Model
{
    protected $table = 'detail_hardware';
    protected $primaryKey = 'id_detailH';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tempat',
        'id_aset'
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
