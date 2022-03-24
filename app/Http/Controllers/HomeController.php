<?php
namespace App\Http\Controllers;

use App\Models\Formulario;
use App\Models\Permiso;
use App\Models\Sucursal;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    public function Home()
    {   
        $data = json_encode(collect($this->Info()));
        $Info = Sucursal::find(Config::get('constants.id_sucursal'));
        $Forms = Formulario::where('sucu_id', Config::get('constants.id_sucursal'))->get();        
        $denuncias = json_decode(collect($this->Denun()));
        // dd($data);
        return view('main.home-view', compact('Info', 'Forms', 'data','denuncias'));
    }
    public function Info(){
        $data = [];
        $categorias = $this->Catego();
        $departamentos = collect($this->Depa());
        for ($i=0; count($categorias) > $i ; $i++) { 
            $data['catTotal'][] = $categorias[$i]->total;
            $data['catNombre'][] = $categorias[$i]->cate;
        }
        for ($i=0; $i < count($departamentos) ; $i++) { 
            $data['depTotal'][] = $departamentos[$i]->total;
            $data['depNombre'][] = $departamentos[$i]->depa;
        }
        return $data;
    }
    public function Catego()
    {
            $categorias = DB::select('Select count(*) as total ,ct.nomb_categoria as cate  from permisos as pm 
            inner join permiso_detalle as pd on pd.perm_id = pm.perm_id and pd.preg_id = 193 
            right join categorias as ct on ct.id_categoria = pd.perd_respuesta group by ct.id_categoria
        ');
         return $categorias;
    }
    public function Denun()
    {
        $ing = DB::select('Select Count(*) as total from permisos 
        where esta_id != 1 AND esta_id !=11 and esta_id != 14 
        and esta_id !=15  and esta_id !=16');
        $fin = DB::select('Select Count(*) as total from permisos 
        where esta_id != 1 AND esta_id != 11 and esta_id = 14 
        and esta_id !=15  or esta_id =16');
        $denun = array_merge($ing, $fin);
        return $denun;

    }
    public function Depa()
    {
        $departamentos = DB::select('Select count(*) as total, dp.DEPA_NOMBRE as depa from permisos as pm
        inner join permiso_detalle as pd 
        on pd.perm_id = pm.perm_id
        right join departamento as dp 
        on dp.DEPA_NOMBRE = pd.perd_respuesta 
        and pd.preg_id = 159
        group by dp.DEPA_NOMBRE');
      
        return $departamentos;
    }
    public function Login()
    {
        return view('main.login');
    }

    public function GetVista($Vista)
    {
        switch ($Vista) {
            case 0:return view('workflow.index');
            case 1:return view('workflow.seguimiento');
            default:return;
        }
    }

    public function Estadisticas()
    {
        return $this->Home();
    }
}
