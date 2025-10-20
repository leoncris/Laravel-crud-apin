<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class existencia_bodegaModel extends Model
{

    protected $table='erp70.demo.existencia_bodega';
    protected $primarykey=['ARTICULO','BODEGA'];
    public $incrementing = false; 
    protected $keyType = 'string'; 

    protected $fillable = [
        'ARTICULO',
        'BODEGA',
        'CANT_DISPONIBLE',
    ];

    // Relación con articulo
    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'ARTICULO', 'ARTICULO');
    }

     public function series()
    {
        return $this->hasMany(existencia_serieModel::class, 'ARTICULO', 'ARTICULO')
                    ->whereColumn('BODEGA', 'BODEGA');
    }
    public function precio()
    {
        return $this->hasOne(articuloprecioModel::class, 'ARTICULO', 'ARTICULO');
    }

}
