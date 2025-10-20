<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Productos extends Model
{
    
    protected $table='productos';
    protected $primarykey='id';



    // Lista de campos que son fechas
    protected $dateFields = ['fecha_creacion', 'fecha_ult_modi'];

    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->dateFields) && !empty($value)) {
            $this->attributes[$key] = $this->normalizeDate($value);
        } else {
            parent::setAttribute($key, $value);
        }
    }

    private function normalizeDate($value)
    {
        try {
            // Formato dd/mm/YYYY
            return Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
        } catch (\Exception $e) {
            // Si ya viene en formato Y-m-d o es parseable
            return Carbon::parse($value)->format('Y-m-d');
        }
    }

    protected $fillable =[
            'id',	
            'nombre',	
            'activo',
            'precio',	
            'clase_abc',	
            'fecha_creacion',	
            'usuario_creacion',	
            'fecha_ult_modi',	
            'usuario_ult_modi',	
            'id_impuesto',	
            'cuenta_contable',

    ];


}
