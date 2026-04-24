<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class MenuModel extends Model {
    const TABLE_NAME = "seguridad.menu";
    protected $table = "seguridad.menu";
    protected $primaryKey = "id_menu";
    public $timestamps = false;

    public static function consultaMenuOpcionesPadre($id_usuario){
        
        $resultado = DB::select('Select * from seguridad.consulta_menu_opciones_padre(?)',
        [
            $id_usuario
        ]);

        return $resultado;
    }
    public static function consultaMenuOpcionesHijoXPadre($id_usuario, $id_menu_padre){
        
        $resultado = DB::select('Select * from seguridad.consulta_menu_opciones_hijos_x_padre(?, ?)',
        [
            $id_usuario,
            $id_menu_padre
        ]);

        return $resultado;
    }
    

}

?>