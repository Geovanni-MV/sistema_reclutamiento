<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;

class EstatusVacantesSedesModel extends Model {
    const TABLE_NAME = "reclutamiento.estatus_vacantes_sedes";
    protected $table = "reclutamiento.estatus_vacantes_sedes";
    protected $primaryKey = "id_estatus_vacante_sede";
    public $timestamps = false;

    
}

?>