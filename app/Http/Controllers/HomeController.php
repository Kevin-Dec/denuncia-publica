<?php
namespace App\Http\Controllers;

use App\Models\Formulario;
use App\Models\Permiso;
use App\Models\Sucursal;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller {

    public function Home(){
        $Info = Sucursal::find(Config::get('constants.id_sucursal'));
        $Forms = Formulario::where('sucu_id', Config::get('constants.id_sucursal'))->get();
        $Permiso = Permiso::where('usua_id', 1)->where('perm_estado', -1)->first();

        return view('main.home-view', compact('Info', 'Forms', 'Permiso'));
    }

    public function Login(){
        return view('main.login');
    }

    public function GetVista($Vista){
        switch ($Vista){
            case 0: return view('workflow.index');
            case 1: return view('workflow.seguimiento');
            default: return;
        }
    }

    public function Estadisticas()
    {
        return view('inicio.estadisticas');
    }
}
