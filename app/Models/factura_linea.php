<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class factura_linea extends Model
{
     use HasFactory;
    
    protected $table='erp70.demo.FACTURA_LINEA';
    protected $primarykey=['FACTURA','TIPO_DOCUMENTO','LINEA'];

    //  protected $fillable = ['FACTURA', 
    //                         'LINEA',
    //                         'BODEGA', 
    //                         'ARTICULO', 
    //                         'CANTIDAD',
    //                         'PRECIO_UNITARIO',
    //                         'TOTAL_IMPUESTO1',
    //                         'PRECIO_TOTAL',

    //                     ];


  public function factura()
    {
        return $this->belongsTo(factura::class, 'FACTURA');
    }

    public function articulo()
{
    return $this->belongsTo(Articulo::class, 'ARTICULO','ARTICULO');
}

}
