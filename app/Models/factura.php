<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class factura extends Model
{
    
     use HasFactory;

    protected $table='erp70.demo.factura';
    protected $primarykey='factura';

    public function facturaLineas()
    {
        return $this->hasMany(factura_linea::class, 'FACTURA', 'FACTURA')
                    ->whereColumn('TIPO_DOCUMENTO', 'TIPO_DOCUMENTO')
                    ->whereColumn('LINEA', 'LINEA');
    }

    
}
