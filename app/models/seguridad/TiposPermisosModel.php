<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PermisosModel extends Model{
    const TABLE_NAME = "seguridad.tipos_permisos";
    protected $table = "seguridad.tipos_permisos";
    protected $primaryKey = "id_tipo_permiso";
    public $timestamps = false;
}