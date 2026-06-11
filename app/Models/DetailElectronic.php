<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailElectronic extends Model
{
    protected $table = 'detail_electronics';
    protected $primaryKey = 'id_detailE';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'operating_system',
        'system_model',
        'processor',
        'memory',
        'id_aset'
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
