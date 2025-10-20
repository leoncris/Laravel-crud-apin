<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class existencia_serieModel extends Model
{
    protected $table = 'erp70.demo.existencia_serie';
    protected $primarykey=['ARTICULO','BODEGA'];
    public $incrementing = false; 
    protected $keyType = 'string'; 

    protected $fillable = [
        'ARTICULO',
        'BODEGA',
        'SERIE_INICIAL',
        'SERIE_FINAL',
        'CANTIDAD',
    ];

    // Relación con articulo
    public function articulo()
    {
        return $this->belongsTo(articulo::class, 'ARTICULO', 'ARTICULO');
    }

}
