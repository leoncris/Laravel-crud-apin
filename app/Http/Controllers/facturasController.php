<?php

namespace App\Http\Controllers;

use App\Models\factura;
use Illuminate\Http\Request;

class facturasController extends Controller
{
    public function index ()
    {

        $factuas = factura::SELECT('FACTURA','TIPO_DOCUMENTO','ASIENTO_DOCUMENTO','TOTAL_IMPUESTO1','FECHA','TOTAL_FACTURA')
            ->with(['facturaLineas:FACTURA,TIPO_DOCUMENTO,LINEA,ARTICULO,CANTIDAD,PRECIO_UNITARIO,TOTAL_IMPUESTO1,PRECIO_TOTAL',
                    'facturaLineas.articulo:ARTICULO,DESCRIPCION,TIPO,ARTICULO_CUENTA,IMPUESTO,COSTO_PROM_LOC,USA_NUMEROS_SERIE'])
                    ->paginate(15);
                    //->get();
        //  ->where('FACTURA','=','17DS000C3112');

          if ($factuas->isEmpty()){
                $data =[
                    'mesage'=>'No se encontraron Productos',
                    'status'=>200
                ];
                
                return response()->json($data,200);

            }

            return response()->json( $factuas,200);

    }
}
