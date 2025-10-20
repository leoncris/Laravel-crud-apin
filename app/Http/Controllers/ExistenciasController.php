<?php

namespace App\Http\Controllers;

use App\Models\articuloprecioModel;
use App\Models\existencia_bodegaModel;
use App\Models\master_integraModel;
use Illuminate\support\Facades\DB; 
use Illuminate\Http\Request;

class ExistenciasController extends Controller
{
    public function consultaexist( $bode,$vend,$art )
    {
        //$precio=master_integraModel::on('sqlser_filament');

        $nivelprecio = master_integraModel::select('nivel_precio','activo')
            ->where('bodega', $bode )
            ->WHERE('vendedor','=', $vend)
            //->WHERE('activo', '=','S' )
            ->first();

           if (!$nivelprecio) {
                return response()->json([
                    'message' => 'No se encontró nivel de precio para este vendedor/bodega',
                    'status'  => 404
                ], 404);
            }

            if ($nivelprecio->activo == 'N') {
                return response()->json([
                    'message' => 'Usuario inactivo',
                    'status'  => 404
                ], 404);
}
            $precio = articuloprecioModel::select('NIVEL_PRECIO', 'PRECIO', 'FECHA_INICIO', 'FECHA_FIN')
                             ->where('NIVEL_PRECIO','=', $nivelprecio->nivel_precio)
                             ->where('ARTICULO', $art)
                             ->first();


              if (!$precio){
                $data =[
                    
                    'mesage'=> 'No hay precio definido',
                    'status'=>404
                ];
                
                return response()->json($data,404);

            }


            $existencia = existencia_bodegaModel::with([
                    'precio' => function($query) use ($nivelprecio, $art) {
                        $query->select('ARTICULO','NIVEL_PRECIO','PRECIO','FECHA_INICIO','FECHA_FIN')
                            ->where('NIVEL_PRECIO', $nivelprecio->nivel_precio)
                            ->where('ARTICULO', $art);
                    },
                    'series' => function($query) {
                        $query->select('ARTICULO','BODEGA','SERIE_INICIAL','SERIE_FINAL','CANTIDAD');
                    }
                ])
                ->where('BODEGA', $bode)
                ->where('ARTICULO', $art)
                ->first();
        

            if (!$existencia ){
                $data =[
                    'mesage'=>'No hay existencias',
                    'status'=>404
                ];
                
                return response()->json($data,404);

            }

            //  $data =[
            //        // 'existencia' =>$existencia,
            //        'nivel_precio'=> $precio,
            //         'status'=>200             
            // ];
        $data = [
                'existencia' => [
                        'articulo' => $existencia->ARTICULO,
                        'bodega'   => $existencia->BODEGA,
                        'precio' => $existencia->precio,
                        'cantidad' => $existencia->CANT_DISPONIBLE
                        //'series'   => $existencia->series //->pluck('SERIE_INICIAL') 
                    ],
                    'status' => 200
                 ];

            return response()->json($data ,200);

    }

}
