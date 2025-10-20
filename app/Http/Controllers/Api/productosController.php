<?php

namespace App\Http\Controllers\Api;

use App\Models\Productos;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
Use Illuminate\support\Facades\Validator;

class productosController extends Controller
{
     public function index()
    {
            $productos = Productos::all();

            if ($productos->isEmpty()){
                $data =[
                    'mesage'=>'No se encontraron Productos',
                    'status'=>200
                ];
                
                return response()->json($data,200);

            }

            return response()->json($productos,200);

    }

    public function store( Request $request)
    {

        //     $res =  $request->all();
       //    dd($res);

        ///////Validando todo el Request
            $validator = Validator::make($request->all(),[
                'nombre'=>'required|max:255',
                'id_impuesto'=>'required',
                'cuenta_contable'=>'required',
                'precio'=>'required|numeric'

            ]);

            if ($validator->fails()){
                $data =[
                        'message'=> 'Error en la validacion de los datos',
                        'errors'=>$validator->errors(),
                        'estatus'=>400
                ];
                return response()->json($data,400);

            }
            $producto = new productos();  

                    
                // if ($request->activo ==='on'){
                //     $cb_estado =1;
                // }
                // else{
                //     $cb_estado=0;
                // };

                //dd( $cb_estado);
                
                $producto->nombre = $request->nombre;
                $producto->activo = $request->activo;
                $producto->precio =$request->precio;
                $producto->clase_abc =$request->clase_abc; 
                $producto->id_impuesto =$request->id_impuesto;
                $producto->cuenta_contable =$request->cuenta_contable;
                $producto->fecha_creacion =$request->fecha_creacion;
                $producto->usuario_creacion =$request->usuario_creacion;
                $producto->fecha_ult_modi =$request->fecha_ult_modi;
                $producto->usuario_ult_modi =$request->usuario_ult_modi;
              
               //$producto->unidad_almacen_id =$request->unidad_almacen_id;
               // $producto->unidad_venta_id =$request->unidad_venta_id;
                

                $producto->save();

            if( !$producto){
                     $data =[
                        'message'=> 'Error al crear el producto',
                        'estatus'=>500
                ];
                return response()->json($data ,500);
            };

            $data =[
                    'productos' =>$producto,
                    'status'=>201             
            ];
            return response()->json($data ,500);
    }

    public function show($id)
    {
            $productos = Productos::find($id) ;
        

            if (!$productos){
                $data =[
                    'mesage'=>'Producto no encontrado',
                    'status'=>404
                ];
                
                return response()->json($data,404);

            }

             $data =[
                    'productos' =>$productos,
                    'status'=>200             
            ];
            return response()->json($data ,200);

    }

    public function destroy($id)
    {
             $productos = Productos::find($id) ;

              if (!$productos){
                    $data =[
                        'mesage'=>'Producto no encontrado',
                        'status'=>404
                       ];
                       return response()->json($data,404);
                 }
                $productos->delete();

                 $data =[
                    'mesage'=>'Producto eliminado',
                    'status'=>200
                ];

                return response()->json($data,200);

    }

    public function update(Request $request, $id )
    {
        $producto = Productos::find($id) ;

        if (!$producto){
                    $data =[
                        'mesage'=>'Producto no encontrado',
                        'status'=>404
                       ];
                       return response()->json($data,404);
                 }
              
             ///////Validando todo el Request
            $validator = Validator::make($request->all(),[
                'nombre'=>'required|max:255',
                'id_impuesto'=>'required',
                'cuenta_contable'=>'required',
                'precio'=>'required|numeric'

            ]);

            if($validator->fails()) {
                $data =[
                        'mesage'=>'Error en la validacion de los datos',
                        'errors'=>$validator->errors(),
                        'status'=>400
                       ];
                return response()->json($data,400);

            }

                $producto->nombre = $request->nombre;
                $producto->activo = $request->activo;
                $producto->precio =$request->precio;
                $producto->clase_abc =$request->clase_abc; 
                $producto->id_impuesto =$request->id_impuesto;
                $producto->cuenta_contable =$request->cuenta_contable;
                $producto->fecha_creacion =$request->fecha_creacion;
                $producto->usuario_creacion =$request->usuario_creacion;
                $producto->fecha_ult_modi =$request->fecha_ult_modi;
                $producto->usuario_ult_modi =$request->usuario_ult_modi;

                $producto->save();
                $data =[
                        'mesage'=>'Producto modificado',
                        'producto'=>$producto,
                        'status'=>200
                       ];
                return response()->json($data,200);

    }

    public function updatereg(Request $request, $id)
    {

        $fechaactua = Carbon::now();

        $producto = Productos::find($id);
            if (!$producto){
                    $data =[
                        'mesage'=>'Producto no encontrado',
                        'status'=>404
                       ];
                     return response()->json($data,404);
            }
            
       
                 ///////Validando todo el Request
            $validator = Validator::make($request->all(),[
                'nombre'=>'max:255',
                'id_impuesto'=>'string|max:20',
                'cuenta_contable'=>'string|max:30',
                'precio'=>'numeric'

            ]);

            if ($validator->fails()){
                $data =[
                        'mesage'=>'Error em validacion de datos',
                        'errors'=>$validator->errors(),
                        'status'=>400
                       ];
                     return response()->json($data,404);

            }

            if($request->has('nombre')){
                $producto->nombre = $request->nombre;
               // $producto->fecha_ult_modi =$fechaactua;
              //  $producto->usuario_ult_modi ='SA_API';


            }
            if($request->has('activo')){
                $producto->activo = $request->activo;
                $producto->fecha_ult_modi =$fechaactua;
                $producto->usuario_ult_modi ='SA_API';

            }
            if($request->has('precio')){
                $producto->precio = $request->precio;
                 $producto->fecha_ult_modi =$fechaactua;
                $producto->usuario_ult_modi ='SA_API';

            }
            if($request->has('clase_abc')){
                $producto->clase_abc = $request->clase_abc;
                 $producto->fecha_ult_modi =$fechaactua;
                $producto->usuario_ult_modi ='SA_API';

            }
            if($request->has('id_impuesto')){
                $producto->id_impuesto = $request->id_impuesto;
                 $producto->fecha_ult_modi =$fechaactua;
                $producto->usuario_ult_modi ='SA_API';

            }
            if($request->has('cuenta_contable')){
                $producto->cuenta_contable = $request->cuenta_contable;
                 $producto->fecha_ult_modi =$fechaactua;
                $producto->usuario_ult_modi ='SA_API';

            }
            
          $producto->save();

            $data =[
                        'mesage'=>'Producto Actualizado',
                        'errors'=>$producto,
                        'status'=>200
                       ];
                     return response()->json($data,200);

    }

}
