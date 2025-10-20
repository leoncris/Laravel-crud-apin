<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class articulo extends Model
{
      use HasFactory;

    protected $connection='sqlserv_filament';
    protected $table='demo.articulo';
    protected $primarykey='articulo';
    
    public $incrementing = false; 
    protected $keyType = 'string'; 

    
    protected $fillable = [
        'ARTICULO',
        'DESCRIPCION',
        'TIPO',
        'USA_NUMEROS_SERIE',
        'COSTO_PROM_LOC',
    ];


    public function facturalinea()
    {
        
         return $this->hasMany(factura_linea::class, 'ARTICULO', 'ARTICULO');
    }


        // Relación con existencia por bodega
    public function existenciasBodega()
    {
        return $this->hasMany(existencia_bodegaModel::class, 'ARTICULO', 'ARTICULO');
    }

    // Relación con existencia por serie
    public function existenciasSerie()
    {
        return $this->hasMany(existencia_serieModel::class, 'ARTICULO', 'ARTICULO');
    }


      public function precios()
    {
        return $this->hasMany(articuloprecioModel::class, 'ARTICULO', 'ARTICULO');
    }

}
