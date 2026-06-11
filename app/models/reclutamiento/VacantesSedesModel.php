<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class VacantesSedesModel extends Model {
    const ABIERTA = 1;
    const CUBIERTA = 2;
    const PAUSADA = 3;
    const CERRADA = 4;
    const CANCELADA = 5;

    protected $table = "reclutamiento.vacantes_sedes";
    protected $primaryKey = "id_vacante_sede";
    public $timestamps = false;
    protected $fillable = [
        'id_sede',
        'id_vacante',
        'id_empresa',
        'id_estatus_vacante_sede',
        'numero_vacantes_disponibles',
        'mantener_abierta',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    
    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();
        //FILTROS
        if (isset($filtros['buscador']) && trim($filtros['buscador']) !== '') {
            $query->where(
                'nombre_empresa',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );
        }
        //POR ID PRIMARIA
        if(isset($filtros['id_vacante'])){
            if(is_numeric($filtro['id_vacante'])){
                $query->where('id_vacante', $filtros['id_vacante']);
            }
        }
        //POR VACANTE
        if(isset($filtros['id_vacante'])){
            if(is_numeric($filtro['id_vacante'])){
                $query->where('id_vacante', $filtros['id_vacante']);
            }
        }
        //POR SEDE
        if(isset($filtros['id_sede'])){
            if(is_numeric($filtro['id_sede'])){
                $query->where('id_sede', $filtros['id_sede']);
            }
        }
        //POR ESTATUS
        if(isset($filtros['id_estatus_vacante_sede'])){
            if(is_numeric($filtro['id_estatus_vacante_sede'])){
                $query->where('id_estatus_vacante_sede', $filtros['id_estatus_vacante_sede']);
            }
        }
        //POR ESTATUS MATENER_ABIERTO
        if(isset($filtros['mantener_abierta'])){
            if(is_bool($filtro['mantener_abierta'])){
                $query->where('mantener_abierta', $filtros['mantener_abierta']);
            }
        }
        //POR ACTIVO
        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->with([
                'sede',
                'empresa',
                'vacante',
                'estatus'
                ])
            ->orderBy('id_empresa', 'ASC')
            ->get();
    }

    public function sede(){
        return $this->belongsTo(SedesModel::class,'id_sede', 'id_sede');
    }

    public function empresa(){
        return $this->belongsTo(EmpresasModel::class,'id_empresa', 'id_empresa');
    }

    public function vacante(){
        return $this->belongsTo(VacantesModel::class,'id_vacante', 'id_vacante');
    }

    public function estatus(){
        return $this->belongsTo(EstatusVacantesSedesModel::class,'id_estatus_vacante_sede', 'id_estatus_vacante_sede');
    }

    public static function vacantesDisponiblesPorSede(array $filtros = [])
    {
        return self::query()
            ->from('reclutamiento.vacantes AS rv')
            ->select(
                'rv.id_vacante',
                'rv.nombre_vacante'
            )
            ->whereIn('rv.id_estatus_vacante', [1, 2])
            ->whereNotExists(function ($query) use ($filtros) {
                $query->selectRaw(1)
                    ->from('reclutamiento.vacantes_sedes AS rvs')
                    ->whereColumn('rvs.id_vacante', 'rv.id_vacante')
                    ->where('rvs.id_sede', $filtros['id_sede']);
            })
            ->orderBy('rv.nombre_vacante')
            ->get();
    }
}

?>