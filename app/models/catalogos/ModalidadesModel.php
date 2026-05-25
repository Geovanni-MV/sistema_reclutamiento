<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class ModalidadesModel extends Model {

    const TABLE_NAME = "catalogos.modalidades";
    protected $table = "catalogos.modalidades";
    protected $primaryKey = "id_modalidad";

    protected $fillable = [
        'nombre_modalidad',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_modalidad',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_modalidad', 'ASC')
            ->get();
    }
}

?>