<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class MenuModel extends Model {
    const TABLE_NAME = "seguridad.menu";
    protected $table = "seguridad.menu";
    protected $primaryKey = "id_menu";
    public $timestamps = false;
    protected $fillable = [
        'id_menu_padre',
        'es_padre',
        'es_colapsable',
        'nombre_menu',
        'icono_clase',
        'descripcion',
        'orden',
        'ruta',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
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

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS: Por nombre del menu
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {
            $query->where(
                'nombre_menu',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );
        }
        //Por activos
        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        //Solo menu padre
        if(isset($filtros['es_padre'])){
            $query->where('es_padre', $filtros['es_padre']);
        }
        //Por menu padre
        if(isset($filtros['id_menu_padre'])){
            $query->where('id_menu_padre', $filtros['id_menu_padre']);
        }
        return $query
            ->orderBy('orden', 'ASC')
            ->get();
    }
    

}

?>