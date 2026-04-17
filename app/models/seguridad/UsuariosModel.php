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

}

?>