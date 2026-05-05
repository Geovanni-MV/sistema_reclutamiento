<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposCondicionalesModel extends Model {
    const TABLE_NAME = "reclutamiento.tipos_condicionales";
    protected $table = "reclutamiento.tipos_condicionales";
    protected $primaryKey = "id_tipo_condicional";
    public $timestamps = false;
}

?>