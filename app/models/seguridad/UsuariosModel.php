<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class UsuariosModel extends Model {
    const TABLE_NAME = "seguridad.usuarios";
    protected $table = "seguridad.usuarios";
    protected $primaryKey = "id_usuario";
    public $timestamps = false;

    public static function registrar_actualizar_usuario($id_usuario, $nombres, $apellidos, $telefono, $correo_electronico, $clave_hash){
        $resultado = DB::select('Select * from seguridad.registrar_actualizar_usuario(?,?,?,?,?,?)',
        [
            $id_usuario, 
            $nombres, 
            $apellidos, 
            $telefono, 
            $correo_electronico, 
            $clave_hash
        ]);

        return $resultado[0];
    }
}

?>