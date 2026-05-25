<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EstadosModel extends Model{
    protected $table = "catalogos.estados";
    protected $primaryKey = "id_estado";
    protected $fillable = [
        'nombre_estado',
        'clave_estado',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamp = false;

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_estado',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->orderBy('id_estado', 'ASC')
            ->get();
    }
}

?>