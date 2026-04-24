<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PermisosModel extends Model{
    const TABLE_NAME = "seguridad.permisos";
    protected $table = "seguridad.permisos";
    protected $primaryKey = "id_permiso";
    public $timestamps = false;
}