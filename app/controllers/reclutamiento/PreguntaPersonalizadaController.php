<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Illuminate\Database\Capsule\Manager as DB;
use Slim\Views\Twig;
use App\Controllers\BaseController;

use App\Models\Reclutamiento\PreguntasPersonalizadasModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasModel;
use App\Models\Reclutamiento\TiposCamposModel;

class  PreguntaPersonalizadaController extends BaseController{
    /**
     * Obtiene datos de la entidad
     */
    public function obtenerDatos(Request $request, Response $response, $args){
                //Inicializa datos de response
        $code = 200;
        $detalles_campos = [];
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            $filtros = [
                "id_entidad" => (isset($parametros['id_entidad'])) ? $parametros['id_entidad'] : 0,
                "tipo_entidad" => (isset($parametros['tipo_entidad'])) ? strtolower(trim($parametros['tipo_entidad'])) : ""
            ];
            //$filtros = [];
            if($filtros['id_entidad'] === 0){
                array_push($detalles_campos, ['campo'=>'id_entidad', 'mensaje'=>'El id de la entidad es requerida.']);
            }else{
                if(!is_numeric($filtros['id_entidad'])){
                    array_push($detalles_campos, ['campo'=>'id_entidad', 'mensaje'=>'El id de la entidad es debe ser numerica.']);
                }
            }
            if(!isset($filtros['tipo_entidad'])){
                array_push($detalles_campos, ['campo'=>'tipo_entidad', 'mensaje'=>'La entidad de las preguntas pertenecientes es requerido']);
            }else{
                if(!in_array($filtros['tipo_entidad'], ['empresa', 'vacante'])){
                    array_push($detalles_campos, ['campo'=>'entidad', 'mensaje'=>'La entidad es invalida']);
                }
            }
            /** datos paginados */
            

            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];

            }else{
                $res['data'] = PreguntasPersonalizadasModel::obtenerDatosXEntidad($filtros);
                $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
            }

            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        } catch (\Throwable $e) {
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";

            $code = 500;

            $res['detalles'] = IS_PRODUC
                ? new \stdClass()
                : [
                    "error" => [
                        "mensaje_error" => $e->getMessage(),
                        "archivo" => $e->getFile(),
                        "linea" => $e->getLine()
                    ]
                ];
        }

        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Registra/Actualiza datos de la entidad + opciones de pregunta personalizada
     */
    public function guardarDatos(Request $request, Response $response, $args) {
        $code = 200;
        $detalles_campos = [];
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data"    => [],
            "detalles" => []
        ];

        try {
            $datos = json_decode($request->getBody()->getContents(), true);

            if (!isset($datos['preguntas']) || !is_array($datos['preguntas'])) {
                throw new \Exception("El formato de los datos es incorrecto o no se enviaron preguntas.");
            }

            $preguntas  = $datos['preguntas'] ?? [];
            $id_entidad = $datos['id_entidad'] ?? 0;
            $tipo_entidad = strtolower(trim($datos['tipo_entidad'])) ?? "";

            // Validaciones iniciales
            if ($id_entidad == 0 || !is_numeric($id_entidad)) {
                $detalles_campos[] = [
                    "campo" => "id_entidad",
                    "mensaje" => "El id de la entidad es inválido."
                ];
            }
            if (empty($tipo_entidad)) {
                $detalles_campos[] = [
                    "campo" => "tipo_entidad",
                    "mensaje" => "El id de la entidad es inválido."
                ];
            }else if(!in_array($tipo_entidad, ['empresa', 'vacante'])){
                $detalles_campos[] = [
                    "campo" => "tipo_entidad",
                    "mensaje" => "La entidad es invalida."
                ];
            }

            if (empty($preguntas)) {
                $detalles_campos[] = [
                    "campo" => "preguntas",
                    "mensaje" => "No se encontraron preguntas para registrar."
                ];
            }

            if (count($detalles_campos) > 0) {
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = ['detalles_campos' => $detalles_campos];
                return $this->jsonResponse($response, $res, $code);
            }

            // Validación por pregunta
            $datos_format = [];
            $campos_requiere_opciones = TiposCamposModel::obtenerDatos(['requiere_opciones' => true]);

            foreach ($preguntas as $preguntaIndex => $pregunta) {

                $errores_pregunta = [];

                $id_pregunta_personalizada = $pregunta['id_pregunta_personalizada'] ?? 0;
                $titulo_pregunta = trim($pregunta['titulo_pregunta'] ?? '');
                $descripcion = trim($pregunta['descripcion'] ?? '');
                $id_tipo_campo = $pregunta['id_tipo_campo'] ?? 0;
                $placeholder = trim($pregunta['placeholder'] ?? '');
                $opciones = $pregunta['opciones'] ?? [];
                $opciones_format = [];

                $respuesta_requerida = filter_var(
                    $pregunta['respuesta_requerida'] ?? null,
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                );

                if (!is_numeric($id_pregunta_personalizada)) {
                    $errores_pregunta[] = [
                        "campo" => "id_pregunta_personalizada",
                        "mensaje" => "El id de la pregunta debe ser numérico."
                    ];
                }

                if ($respuesta_requerida === null) {
                    $errores_pregunta[] = [
                        "campo" => "respuesta_requerida",
                        "mensaje" => "El valor debe ser true o false."
                    ];
                }

                if (empty($titulo_pregunta)) {
                    $errores_pregunta[] = [
                        "campo" => "titulo_pregunta",
                        "mensaje" => "El título de la pregunta es obligatorio."
                    ];
                }

                if (!is_numeric($id_tipo_campo)) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El id del tipo de campo debe ser numérico."
                    ];
                } elseif ($id_tipo_campo == 0) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El id del tipo de campo es obligatorio."
                    ];
                } elseif (
                    TiposCamposModel::where('id_tipo_campo', $id_tipo_campo)
                        ->where('activo', true)
                        ->doesntExist()
                ) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El tipo de campo no existe."
                    ];
                } else {
                    $requiere_opciones = collect($campos_requiere_opciones)
                        ->contains('id_tipo_campo', $id_tipo_campo);

                    if ($requiere_opciones) {
                        if (empty($opciones)) {
                            $errores_pregunta[] = [
                                "campo" => "opciones",
                                "mensaje" => "Las opciones son obligatorias para este tipo de campo."
                            ];
                        } else {
                            foreach ($opciones as $opcionIndex => $opcion) {
                                $errores_opcion = [];

                                $id_opcion_respuesta = $opcion['id_opcion_respuesta'] ?? 0;
                                $nombre_opcion = trim($opcion['nombre_opcion'] ?? '');
                                $es_valor_esperado = filter_var(
                                    $opcion['es_valor_esperado'] ?? null,
                                    FILTER_VALIDATE_BOOLEAN,
                                    FILTER_NULL_ON_FAILURE
                                );

                                if (!is_numeric($id_opcion_respuesta)) {
                                    $errores_opcion[] = [
                                        "campo" => "id_opcion_respuesta",
                                        "mensaje" => "El ID de la opción debe ser numérico."
                                    ];
                                }

                                if (empty($nombre_opcion)) {
                                    $errores_opcion[] = [
                                        "campo" => "nombre_opcion",
                                        "mensaje" => "El nombre de la opción es obligatorio."
                                    ];
                                }

                                if ($es_valor_esperado === null) {
                                    $errores_opcion[] = [
                                        "campo" => "es_valor_esperado",
                                        "mensaje" => "El valor debe ser true o false."
                                    ];
                                }

                                if (!empty($errores_opcion)) {
                                    $errores_pregunta[] = [
                                        "campo" => "opciones",
                                        "opcion" => $opcionIndex,
                                        "errores" => $errores_opcion
                                    ];
                                } else {
                                    $opciones_format[] = [
                                        "id_opcion_respuesta" => (int) $id_opcion_respuesta,
                                        "nombre_opcion" => $nombre_opcion,
                                        "es_valor_esperado" => $es_valor_esperado
                                    ];
                                }
                            }
                        }
                    }
                }

                if (!empty($errores_pregunta)) {
                    $detalles_campos[] = [
                        "pregunta" => [
                            "indice"=> $preguntaIndex,
                            "id_pregunta_personalizada" => $id_pregunta_personalizada
                        ],
                        "errores" => $errores_pregunta
                    ];
                } else {
                    $datos_format[] = [
                        "id_pregunta_personalizada" => (int) $id_pregunta_personalizada,
                        "titulo_pregunta" => $titulo_pregunta,
                        "descripcion" => $descripcion,
                        "placeholder" => $placeholder,
                        "respuesta_requerida" => $respuesta_requerida,
                        "id_tipo_campo" => $id_tipo_campo,
                        "opciones" => $opciones_format
                    ];
                }
            }

            // Si alguna pregunta tuvo errores, no se persiste nada
            if (count($detalles_campos) > 0) {
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = ['detalles_campos' => $detalles_campos];
                return $this->jsonResponse($response, $res, $code);
            }

            // ── Persistencia ───────────────────────────────────────────────────
            DB::beginTransaction();

            foreach ($datos_format as $pregunta_data_format) {

                $id_pregunta_personalizada = $pregunta_data_format['id_pregunta_personalizada'];
                $requiere_opciones = collect($campos_requiere_opciones)
                    ->contains('id_tipo_campo', $pregunta_data_format['id_tipo_campo']);

                if ($id_pregunta_personalizada == 0) {
                    // ── INSERT pregunta ────────────────────────────────────────
                    $insert_pregunta = PreguntasPersonalizadasModel::create([
                        'id_entidad' => $id_entidad,
                        'tipo_entidad' => $tipo_entidad,
                        'titulo_pregunta' => $pregunta_data_format['titulo_pregunta'],
                        'descripcion' => $pregunta_data_format['descripcion'],
                        'placeholder' => $pregunta_data_format['placeholder'],
                        'id_tipo_campo' => $pregunta_data_format['id_tipo_campo'],
                        'respuesta_requerida' => $pregunta_data_format['respuesta_requerida']
                    ]);

                    if ($requiere_opciones) {
                        foreach ($pregunta_data_format['opciones'] as $opcion_data) {
                            // En insert siempre son opciones nuevas (id == 0)
                            OpcionesRespuestaPreguntasModel::create([
                                'id_pregunta_personalizada' => $insert_pregunta->id_pregunta_personalizada,
                                'nombre_opcion' => $opcion_data['nombre_opcion'],
                                'es_valor_esperado' => $opcion_data['es_valor_esperado']
                            ]);
                        }
                    }

                } else {
                    // ── UPDATE pregunta ────────────────────────────────────────
                    $update_pregunta = PreguntasPersonalizadasModel::find($id_pregunta_personalizada);

                    if (!$update_pregunta) {
                        DB::rollBack();
                        $res['estatus'] = false;
                        $res['mensaje'] = "Pregunta no encontrada.";
                        $code = 400;
                        $res['detalles'] = [
                            "mensaje" => "La pregunta con id {$id_pregunta_personalizada} no fue encontrada. Revise sus parámetros."
                        ];
                        return $this->jsonResponse($response, $res, $code);
                    }

                    // Variable correcta: $update_pregunta (no $update_data)
                    $update_pregunta->id_entidad = $id_entidad;
                    $update_pregunta->tipo_entidad = $tipo_entidad;
                    $update_pregunta->titulo_pregunta = $pregunta_data_format['titulo_pregunta'];
                    $update_pregunta->descripcion = $pregunta_data_format['descripcion'];
                    $update_pregunta->placeholder = $pregunta_data_format['placeholder'];
                    $update_pregunta->id_tipo_campo = $pregunta_data_format['id_tipo_campo'];
                    $update_pregunta->respuesta_requerida = $pregunta_data_format['respuesta_requerida'];
                    $update_pregunta->fecha_actualizacion = date('Y-m-d H:i:s');
                    $update_pregunta->save();

                    if ($requiere_opciones) {
                        foreach ($pregunta_data_format['opciones'] as $opcion_data) {
                            // Variable leída del array actual, no del scope exterior
                            $id_opcion = $opcion_data['id_opcion_respuesta'];

                            if ($id_opcion == 0) {
                                // INSERT opción nueva
                                OpcionesRespuestaPreguntasModel::create([
                                    'id_pregunta_personalizada' => $id_pregunta_personalizada,
                                    'nombre_opcion' => $opcion_data['nombre_opcion'],
                                    'es_valor_esperado' => $opcion_data['es_valor_esperado']
                                ]);
                            } else {
                                // UPDATE opción existente
                                $update_opcion = OpcionesRespuestaPreguntasModel::where('id_pregunta_personalizada', $id_pregunta_personalizada)
                                ->where('id_opcion_respuesta', $id_opcion)
                                ->first();

                                if ($update_opcion) {
                                    // Campos leídos de $opcion_data, no de $pregunta_data_format
                                    $update_opcion->id_pregunta_personalizada = $id_pregunta_personalizada;
                                    $update_opcion->nombre_opcion = $opcion_data['nombre_opcion'];
                                    $update_opcion->es_valor_esperado  = $opcion_data['es_valor_esperado'];
                                    $update_opcion->fecha_actualizacion = date('Y-m-d H:i:s');
                                    $update_opcion->save();
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();
            $res['estatus'] = true;
            $res['mensaje'] = "Datos guardados correctamente.";
            $res['data'] = ['total_procesadas' => count($datos_format)];

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            $res['estatus'] = false;
            $res['mensaje'] = 'Error interno en el servidor.';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return $this->jsonResponse($response, $res, 500);
        }

        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Actualiza le estatus "activo" de  la  entidad
     */
    public function cambiarActivo(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);
            //Asignacion de valores
            $id_pregunta_personalizada = (isset($datos_obtenidos['id_pregunta_personalizada'])) ? $datos_obtenidos['id_pregunta_personalizada'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de genero debe ser numerico
            if($id_pregunta_personalizada == 0){
                array_push($detalles_campos, [
                        "campo" => "id_pregunta_personalizada",
                        "mensaje" => "El id de la pregunta es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_pregunta_personalizada)){
                    array_push($detalles_campos, [
                        "campo" => "id_pregunta_personalizada",
                        "mensaje" => "El id de la pregunta debe ser numerica."
                    ]);
                }
            }
            if($activo === null){
                array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo es obligatorio."
                    ]);
            }else{
                if(!is_bool($activo)){
                    array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo debe ser de tipo booleano."
                    ]);
                }
            }
            //Si hay errores, reasignar valores de la repuesta
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            if($res['estatus']){
                $buscar_registro = PreguntasPersonalizadasModel::where('id_pregunta_personalizada', $id_pregunta_personalizada)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Pregunta no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La pregunta no fue encontrada, revice sus parametros."
                    ];
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Actualiza le estatus "activo" de  la  entidad
     */
    public function cambiarActivoOpcionRespuesta(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);
            //Asignacion de valores
            $id_opcion_respuesta = (isset($datos_obtenidos['id_opcion_respuesta'])) ? $datos_obtenidos['id_opcion_respuesta'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de genero debe ser numerico
            if($id_opcion_respuesta == 0){
                array_push($detalles_campos, [
                        "campo" => "id_opcion_respuesta",
                        "mensaje" => "El id de la opción es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_opcion_respuesta)){
                    array_push($detalles_campos, [
                        "campo" => "id_opcion_respuesta",
                        "mensaje" => "El id de la opción debe ser numerica."
                    ]);
                }
            }
            if($activo === null){
                array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo es obligatorio."
                    ]);
            }else{
                if(!is_bool($activo)){
                    array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo debe ser de tipo booleano."
                    ]);
                }
            }
            //Si hay errores, reasignar valores de la repuesta
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            if($res['estatus']){
                $buscar_registro = OpcionesRespuestaPreguntasModel::where('id_opcion_respuesta', $id_opcion_respuesta)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Opción no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La opción no fue encontrada, revice sus parametros."
                    ];
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res, $code);
    }

}
?>