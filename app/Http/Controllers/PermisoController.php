<?php

namespace App\Http\Controllers;

use App\Models\DetallePermiso;
use App\Models\Formulario;
use App\Models\Permiso;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PermisoController extends Controller
{
    public function SavePreguntas(Request $request){

        foreach($request->campoPregunta as $id => $valor){
            DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id) values(?,?,?,?)', [$id, $request->seccion, $valor, Session::get('nuevo-permiso')]);
        }
    }

    public function index(){
        $Permisos = Permiso::join('formularios as f', 'f.form_id', 'permisos.form_id')->where('perm_estado', '>=', 0)->paginate(20);
        return view('permiso.index', compact('Permisos'));
    }

    public function FormPermiso(){

        $Info = Sucursal::find(Config::get('constants.id_sucursal'));
        $Forms = Formulario::where('sucu_id', Config::get('constants.id_sucursal'))->get();
        $Permiso = Permiso::where('usua_id', 1)->where('perm_estado', -1)->first();

        if(!isset($Permiso->perm_id)){
            $Permiso = new Permiso();
            $Permiso->perm_estado = -1;
            $Permiso->usua_id = Session::get('user-info')->usua_id;
            $Permiso->form_id = $Forms[0]->form_id;
            $Permiso->perm_fecha = date('Y-m-d');
            $Permiso->save();
        }

        Session::put('nuevo-permiso', $Permiso->perm_id);

        return view('permiso.form_proyecto', compact('Info', 'Forms', 'Permiso'));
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
        DB::update('update permisos set perm_estado = 0, form_id = ?, perm_fecha = ? where perm_estado = -1', [$request->SelectForm, date('Y-m-d')]);
        return $this->index();
    }
}
