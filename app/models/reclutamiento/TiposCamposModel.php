<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposCamposModel extends Model {
    const TABLE_NAME = "reclutamiento.tipos_campos";
    protected $table = "reclutamiento.tipos_campos";
    protected $primaryKey = "id_tipo_campo";
    public $timestamps = false;
}

?>