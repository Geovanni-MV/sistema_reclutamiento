<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class UsuariosModel extends Model {
    const TABLE_NAME = "seguridad.usuarios";
    protected $table = "seguridad.usuarios";
    protected $primaryKey = "id_usuario";
    public $timestamps = false;
    protected $hidden = [
        'clave_hash'
    ];

    public static function registrar_actualizar_usuario($id_usuario, $nombres, $apellidos, $telefono, $correo_electronico, $id_empresa, $id_tipo_usuario, $clave){
        
        $resultado = DB::select('Select * from seguridad.registrar_actualizar_usuario(?,?,?,?,?,?,?,?)',
        [
            $id_usuario, 
            $nombres, 
            $apellidos, 
            $telefono, 
            $correo_electronico,
            $id_empresa,
            $id_tipo_usuario,
            $clave
        ]);

        return $resultado[0];
    }

    public static function consultarUsuarios()
    {
        return self::query()
            ->join('catalogos.tipos_usuarios as tu', 'tu.id_tipo_usuario', '=', 'seguridad.usuarios.id_tipo_usuario')
            ->join('reclutamiento.empresas as e', 'e.id_empresa', '=', 'seguridad.usuarios.id_empresa')
            ->select(
                'seguridad.usuarios.*',
                'tu.nombre_tipo_usuario',
                'e.nombre_empresa'
            )
            ->orderBy('id_empresa', 'ASC')
            ->get();
    }
    public static function usuarioPorCorreo($correo_electronico)
    {
        return self::query()
            ->where('correo_electronico', $correo_electronico)
            ->join('catalogos.tipos_usuarios as tu', 'tu.id_tipo_usuario', '=', 'seguridad.usuarios.id_tipo_usuario')
            ->join('reclutamiento.empresas as e', 'e.id_empresa', '=', 'seguridad.usuarios.id_empresa')
            ->select(
                'seguridad.usuarios.*',
                'tu.nombre_tipo_usuario',
                'e.nombre_empresa'
            )
            ->first();
    }

}

?>