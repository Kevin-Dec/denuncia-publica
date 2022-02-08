<?php

namespace App\Http\Controllers;

use App\Models\Departamentos;
use App\Models\Municipios;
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

        $departamento = Departamentos::all();

        return view('preguntas.form-preguntas', compact('Preguntas','departamento'));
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

    }
    public function get($DEPA_ID){
        $departamento = Departamentos::all();
        $data = Municipios::where('depa_id', $DEPA_ID)->get(['muni_id as clave', 'muni_nombre as valor']);

        return view('helpers.options', compact('data'));
    }

    public function GetPreguntasHijas($pregunta, $opcion, $seccion, $loading){

        $Preguntas = Pregunta::join('pregunta_accion as pa', 'pa.pred_id', 'preguntas.preg_id', 'preguntas.vali_id' )
        ->where('pa.preg_id', $pregunta)->leftjoin('validaciones as v', 'v.vali_id', 'preguntas.vali_id')->where('pa.opci_id', $opcion)
        ->get(['preguntas.*', DB::raw('0 as secc_id'), 'vali_clase']);
        $hijas = true;       
        $departamento = Departamentos::all();
        return view('preguntas.form-preguntas', compact('Preguntas', 'hijas','departamento'));
    }
}
