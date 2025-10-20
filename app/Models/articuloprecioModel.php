<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class articuloprecioModel extends Model
{
    
    protected $table='erp70.demo.ARTICULO_PRECIO';
    protected $primarykey=['NIVEL_PRECIO','ARTICULO'];
    public $incrementing = false; 
    protected $keyType = 'string'; 

    protected $fillable = [
        'NIVEL_PRECIO',
        'PRECIO',
        'FECHA_INICIO',
        'FECHA_FIN',
    ];

    // Relación con articulo
    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'ARTICULO', 'ARTICULO');
    }


}
