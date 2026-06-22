<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;

class EstatusVacantesSedesModel extends Model {
    const TABLE_NAME = "reclutamiento.estatus_vacantes_sedes";
    protected $table = "reclutamiento.estatus_vacantes_sedes";
    protected $primaryKey = "id_estatus_vacante_sede";
    public $timestamps = false;

    const ABIERTA = 1;
    const CUBIERTA = 2;
    const PAUSADA = 3;
    const CERRADA = 4;
    const CANCELADA = 5;

    
}

?>