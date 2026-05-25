<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class DocumentosModel extends Model {
    const TABLE_NAME = "catalogos.documentos";
    protected $table = "catalogos.documentos";
    protected $primaryKey = "id_documento";
    protected $fillable = [
        'nombre_documento',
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
                'nombre_documento',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->orderBy('id_documento', 'ASC')
            ->get();
    }
}

?>