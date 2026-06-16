<?php

class PreguntasPersonalizadasUtils{
    public static function validarPreguntasEmpresa(array $preguntas){
        $errores = [];
        foreach ($preguntas as $preguntaIndex => $pregunta) {

            $errores_pregunta = [];

            $id_pregunta_personalizada_empresa = $pregunta['id_pregunta_personalizada_empresa'] ?? 0;
            $titulo_pregunta = trim($pregunta['titulo_pregunta'] ?? '');
            $descripcion = trim($pregunta['descripcion'] ?? '');
            $id_tipo_campo = $pregunta['id_tipo_campo'] ?? 0;
            $placeholder = trim($pregunta['placeholder'] ?? '');

            $respuesta_requerida = filter_var(
                $pregunta['respuesta_requerida'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );

            $opciones = $pregunta['opciones'] ?? [];

            if (!is_numeric($id_pregunta_personalizada_empresa)) {
                $errores_pregunta[] = [
                    "campo" => "id_pregunta_personalizada_empresa",
                    "mensaje" => "El id de la pregunta debe ser numérico."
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

                $requiereOpciones = collect($campos_requiere_opciones)
                    ->contains('id_tipo_campo', $id_tipo_campo);

                if ($requiereOpciones) {

                    if (empty($opciones)) {

                        $errores_pregunta[] = [
                            "campo" => "opciones",
                            "mensaje" => "Las opciones son obligatorias para este tipo de campo."
                        ];

                    } else {

                        foreach ($opciones as $opcionIndex => $opcion) {

                            $errores_opcion = [];

                            $id_opcion_respuesta_empresa = $opcion['id_opcion_respuesta_empresa'] ?? 0;
                            $nombre_opcion = trim($opcion['nombre_opcion'] ?? '');

                            if (!is_numeric($id_opcion_respuesta_empresa)) {
                                $errores_opcion[] = [
                                    "campo" => "id_opcion_respuesta_empresa",
                                    "mensaje" => "El ID de la opción debe ser numérico."
                                ];
                            }

                            if (empty($nombre_opcion)) {
                                $errores_opcion[] = [
                                    "campo" => "nombre_opcion",
                                    "mensaje" => "El nombre de la opción es obligatorio."
                                ];
                            }

                            if (!empty($errores_opcion)) {
                                $errores_pregunta[] = [
                                    "campo" => "opciones",
                                    "opcion" => $opcionIndex,
                                    "errores" => $errores_opcion
                                ];
                            }
                        }
                    }
                }
            }

            if (!empty($errores_pregunta)) {

                $errores[] = [
                    "pregunta" => [
                        "indice" => $preguntaIndex,
                        "id_pregunta_personalizada_empresa" => $id_pregunta_personalizada_empresa
                    ],
                    "errores" => $errores_pregunta
                ];

            }
        }
        return $errores;
    }
}

?>