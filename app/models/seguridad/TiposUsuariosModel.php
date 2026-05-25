<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposUsuariosModel extends Model {
    const TABLE_NAME = "catalogos.tipos_usuarios";
    protected $table = "catalogos.tipos_usuarios";
    protected $primaryKey = "id_tipo_catalogos";
    public $timestamps = false;


}

?>