<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use App\Models\PreguntaSeccion;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PreguntaController extends Controller
{
    public function GetPreguntasForm($idForm, $nuevo = 1){

        if($nuevo){
            DB::delete('delete from permiso_detalle where perm_id = ?', [Session::get('nuevo-permiso')]);
        }else{
            DB::update('update permisos set form_id = ? where usua_id = ? and esta_id = -1', [$idForm, 1]);
        }

        $Preguntas = $this->InfoPreguntas('s.secc_id')
                            ->join('seccion_formulario as sf', 'sf.secc_id', 's.secc_id')
                            ->where('preg_padre', 1)
                            ->where('sf.form_id', $idForm)
                            ->get();

        return view('preguntas.form-preguntas', compact('Preguntas'));
    }

    private function InfoPreguntas($seccion = '', $select = [], $idpreg = 'pa.preg_id'){

        $info = array_merge(['p.*', DB::raw('if(isnull(pred_id), 0, 1) as DEPENDE'), 's.secc_id', 's.secc_nombre',
        'perd_respuesta', 'vali_clase', 'preg_orden', 'secf_orden'], $select);

        return PreguntaSeccion::join('preguntas as p', 'p.preg_id', 'pregunta_seccion.preg_id')
        ->join('secciones as s', 's.secc_id', 'pregunta_seccion.secc_id')
        ->leftjoin('validaciones as v', 'v.vali_id', 'p.vali_id')
        ->leftjoin('pregunta_accion as pa', $idpreg, 'p.preg_id')
        ->leftjoin('permiso_detalle as pd', function($join) use ($seccion){
             $join->on('pd.preg_id', 'p.preg_id');
             $join->on('pd.secc_id', $seccion);
            $join->where('perm_id', Session::get('nuevo-permiso'));
        })
        ->distinct()->select($info)->orderBy('secf_orden')
        ->orderBy('preg_orden');


        return Pregunta::join('pregunta_seccion as ps', 'ps.preg_id', 'preguntas.preg_id')
        ->join('secciones as s', 's.secc_id', 'ps.secc_id')
        ->select($info)
        ->leftjoin('permiso_detalle as pd', function($join) use ($seccion){  $join->on('pd.preg_id', 'preguntas.preg_id'); $join->on('pd.secc_id', $seccion); $join->on('perm_id',DB::raw('-1')); })
        ->orderBy('secc_id');
    }

    public function GetPreguntasHijas($pregunta, $opcion, $seccion, $loading){

        $Preguntas = Pregunta::join('pregunta_accion as pa', 'pa.pred_id', 'preguntas.preg_id')->where('pa.preg_id', $pregunta)->where('pa.opci_id', $opcion)
        ->get('preguntas.*', '0 as secc_id');
        $hijas = true;


        if($loading){
            DB::delete('delete from permiso_detalle where preg_id in (select pred_id from pregunta_accion pa where preg_id = ? and opci_id != ?)
             and secc_id = ? and perm_id = ?', [$pregunta, $opcion, $seccion, Session::get('nuevo-permiso')]);
        }

        return view('preguntas.form-preguntas', compact('Preguntas', 'hijas'));
    }
}
