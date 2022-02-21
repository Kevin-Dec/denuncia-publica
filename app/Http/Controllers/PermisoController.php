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
    public function index()
    {
        $Permisos = Permiso::Select('permisos.perm_codigo', 'ped.perd_respuesta as fecha', 'dpt.depa_nombre as localidad', 'pede.perd_respuesta as detalle')
        ->leftjoin('permiso_detalle as ped', 'ped.perm_id','permisos.perm_id')->where('ped.preg_id', '=',158)
        ->leftjoin('permiso_detalle as pd', 'pd.perm_id','permisos.perm_id')->where('pd.preg_id', '=',159)
        ->leftjoin('departamento as dpt','pd.perd_respuesta','dpt.DEPA_ID')
        ->leftjoin('permiso_detalle as pede', 'pede.perm_id','permisos.perm_id')->where('pede.preg_id', '=',162)
        ->get();
        return view('permiso.index', compact('Permisos'));
    }

    public function FormPermiso()
    {

        $Info = Sucursal::find(Config::get('constants.id_sucursal'));
        $Forms = Formulario::where('sucu_id', Config::get('constants.id_sucursal'))->get();

        Session::put('nuevo-permiso', 1);

        return view('permiso.form_proyecto', compact('Info', 'Forms',));
    }


    public function GuardarPermiso(Request $request)
    {
        $id_perm = rand(1, 999999);
        $perm_id = "DEN-" . $id_perm;

        try {
            $Permiso = new Permiso();
            $Permiso->form_id = 15;
            $Permiso->perm_fecha = date("Y-m-d H:i:s");
            $Permiso->esta_id = 19;
            $Permiso->perm_codigo = $perm_id;
            $Permiso->save();
            $id_perm = $Permiso->perm_id;

            foreach ($request->campoPregunta as $id => $valor) {
                try {
                    DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id, form_id) values (?,?,?,?,?)', [$id, $request->seccion, $valor, $id_perm, 15]);
                } catch (\Throwable $th) {
                    Log::error($th);
                }
            }

            $request->validate([
                'campoPreguntaAdjunto' => 'required'
            ]);

            $files = $request->file('campoPreguntaAdjunto')[163];

            foreach ($files as $file) {
                $name = $file->getClientOriginalNAme();
                $file->storeAs('uploads', $name, 'denuncias');
                DB::insert('insert into permiso_detalle (preg_id, secc_id, perd_respuesta, perm_id, form_id) values (?,?,?,?,?)', [163, $request->seccion, $name, $id_perm, 15]);
            }
        } catch (\Throwable $th) {
            Log::error($th);
        }

        return $this->index();
    }
}
