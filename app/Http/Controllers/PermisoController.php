<?php

namespace App\Http\Controllers;

use App\Models\DetallePermiso;
use App\Models\Formulario;
use App\Models\Permiso;
use App\Models\Sucursal;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PermisoController extends Controller
{
    public function SavePreguntas(Request $request){

          dd($request->campoPregunta);
       try {
        foreach($request->campoPregunta as $id => $valor){
            DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id) values(?,?,?,?)', [$id, $request->seccion, $valor, Session::get('nuevo-permiso')]);
            
        }
       } catch (\Throwable $th) {
          dd($th);
       }
    }

    public function index(){
        $Permisos = Permiso::join('formularios as f', 'f.form_id', 'permisos.form_id')->where('esta_id', '>=', 0)->paginate(20);
        return view('permiso.index', compact('Permisos'));
    }

    public function FormPermiso(){

        $Info = Sucursal::find(Config::get('constants.id_sucursal'));
        $Forms = Formulario::where('sucu_id', Config::get('constants.id_sucursal'))->get();
        // $Permiso = Permiso::where('usua_id', 1)->where('esta_id', -1)->first();

        // if(!isset($Permiso->perm_id)){
        //     $Permiso = new Permiso();
        //     $Permiso->esta_id = -1;
        //     $Permiso->usua_id = 0;
        //     $Permiso->form_id = 15;
        //     $Permiso->perm_fecha = date('Y-m-d');
        //     $Permiso->save();
        // }

        Session::put('nuevo-permiso', 1);

        return view('permiso.form_proyecto', compact('Info', 'Forms', ));
    }

    public function SavePregunta(Request $request){
        $request->nombre = str_replace(' ','', $request->nombre);

        $PregHija = DetallePermiso::where('secc_id', $request->seccion)->where('preg_id', $request->nombre)->first();

        if(!isset($PregHija->perd_id)){
            $PregHija = new DetallePermiso();
            $PregHija->preg_id = $request->nombre;
            $PregHija->secc_id = $request->seccion;
            $PregHija->perm_id = Session::get('nuevo-permiso');
        }

        $PregHija->perd_respuesta = $request->valor;
        $PregHija->save();
    }

    public function GuardarPermiso(Request $request){
    //     try { Log::info($request->campoPregunta);
    //      foreach($request->campoPregunta as $id => $valor){
    //         //  DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id, tipp_id) values(?,?,?,?,?)', [$id, $request->seccion, $valor, Session::get('nuevo-permiso'),15]);
             
           
    //      }
    //     } catch (\Throwable $th) {
    //       Log::error($th+"n");
    //     }
    //     Log::info($request->coordenadas);
    //     // DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id, tipp_id) values(?,?,?,?,?)', [$id, $request->seccion, $valor, Session::get('nuevo-permiso'), 1]);
    // // //         return $this->index();
    
    $request->validate([
       'campoPreguntaAdjunto' =>'required'
    ]);
    
    try {
        $files = $request->file('campoPreguntaAdjunto')[160];
        Log::info($request->campoPreguntaAdjunto[160]);
        foreach ($files as $file) {
            $name = $file->getClientOriginalNAme();
            $file->storeAs('uploads', $name, 'denuncias');
        }
    } catch (\Throwable $th) {
        Log::error($th);
    }
        

    


    }
    
}
