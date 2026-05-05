<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasEmpresaModel as PregPersoEmpModel;
use Illuminate\Database\Capsule\Manager as DB;

class EmpresaController extends BaseController{

    public function empresasView(Request $request, Response $response, $args){
        $template_vars = [
        ];/*
        session_start();
        $usuario = $_SESSION['usuario'] ?? [];
        if(empty($usuario)){
            $template_vars['nombre_usuario'] = 'Invitado';
            //El return debe redireccionar, no renderisar
            //return Twig::fromRequest($request)->render($response, 'seguridad/login.twig', $template_vars);
        }else{
            $template_vars['nombre_usuario'] = $usuario['nombre_usuario'] ?? 'Usuario sin nombre';
        }
        session_destroy();*/
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/empresas.twig', $template_vars);
    }

    public function obtenerEmpresas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $empresas = EmpresasModel::orderBy('id_empresa', 'ASC')->get();
            $res['data'] = $empresas;
            $res['mensaje'] = (count($empresas) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

     /**
     * Realiza la busqueda de cualquier tipo de empresa(activo o inacivo)
     */
    public function obtenerEmpresa(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_empresa'])){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($datos['id_empresa'])){
                    array_push($res['mensajes_error'], 'El id de la empresa no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                
                $empresa = EmpresasModel::where('id_empresa', $datos['id_empresa'])->first();
                $res['data'] = $empresa ?? [];
                if($res['data']){
                    $res['mensaje'] = 'Datos encontrados.';
                }else{
                    $res['mensaje'] = 'Sin datos encontrados.';
                }
                
            }
            
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $helpers = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            //Datos Formato
            //Id Empresa
            $id_empresa = (isset($datos['id_empresa'])) ? trim($datos['id_empresa']) : 0;
            //Nombre empresa
            $nombre_empresa = (isset($datos['nombre_empresa'])) ? trim($datos['nombre_empresa']) : '';
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
            }
            if(empty($nombre_empresa)){
                array_push($res['mensajes_error'], 'El nombre de la empresa es requerido.');
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $respuesta_peticion = EmpresasModel::registrarActualizarEmpresa($id_empresa, $nombre_empresa);
                //Se genera la respuesta de acuerdo al return de la funcion en postgresql
                $res['estatus'] = $respuesta_peticion->estatus;
                $res['mensaje'] = $respuesta_peticion->mensaje;
                $res['mensajes_error'] = $helpers->parsePgArray($respuesta_peticion->errores);
            }
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function cambiarEstatus(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $datos = json_decode($request->getBody()->getContents(), true);
            $id_empresa = (!empty($datos['id_empresa'])) ? $datos['id_empresa'] :  0;
            $cambio_estatus = strval($datos['estatus_cambio']) ?? "";
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico');
            }
            if(!is_numeric($cambio_estatus)){
                array_push($res['mensajes_error'], 'El cambio de estatus debe ser numérico');
            }else{
                if($cambio_estatus != 1 && $cambio_estatus != 0){
                    array_push($res['mensajes_error'], 'El estatus no es valido, se usa formato de 1 y/o 0.');
                }
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $empresa_cambio_estatus = EmpresasModel::where('id_empresa', $id_empresa)->first();
                if(!empty($empresa_cambio_estatus)){
                    $empresa_cambio_estatus->activo = $cambio_estatus;
                    $empresa_cambio_estatus->fecha_actualizacion = date('Y-m-d H:i:s');
                    if($empresa_cambio_estatus->save()){
                        $res['estatus'] = true;
                        $res['mensaje'] = 'Se cambio el estatus exitosamente.';
                    }else{
                        $res['estatus'] = false;
                        $res['mensaje'] = 'No se realizo el cambio de estatus.';
                    }
                }
            }
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function subirLogo(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getParsedBody();
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
                return $this->jsonResponse($response, $res);
            }
            
            $empresa = EmpresasModel::where('id_empresa', $id_empresa)->first();
            if(empty($empresa)){
                array_push($res['mensajes_error'], 'La empresa no fue encontrada.');
                return $this->jsonResponse($response, $res);
            }
            $nom_empresa_carpeta_format = strtolower(trim(str_replace(' ', '_', $empresa->nombre_empresa)));
            
            $archivos = $request->getUploadedFiles();
            die(json_encode($archivos));
            if (!isset($archivos['logo'])) {
                array_push($res['mensajes_error'], 'No se recibió ningún logo');
                return $this->jsonResponse($response, $res);
            }
            $logo = $archivos['logo'];
            if ($logo->getError() !== UPLOAD_ERR_OK) {
                array_push($res['mensajes_error'], 'Error al subir el archivo');
                return $this->jsonResponse($response, $res);
            }
            $tiposPermitidos = ['image/png', 'image/jpeg', 'image/webp'];

            if (!in_array($logo->getClientMediaType(), $tiposPermitidos)) {
                array_push($res['mensajes_error'], 'Formato no permitido. Usa PNG, JPG o WEBP');
                return $this->jsonResponse($response, $res);
            }

            $extension = pathinfo($logo->getClientFilename(), PATHINFO_EXTENSION);

            $nombreArchivo = 'empresa_' . $id_empresa . '_logo_' . time() . '.' . $extension;

            $rutaCarpeta = __DIR__ . '/../../../public/uploads/empresas/'.$nom_empresa_carpeta_format.'/logos/';
            die($nom_empresa_carpeta_format);
            $rutaFinal = $rutaCarpeta . $nombreArchivo;

            if (!is_dir($rutaCarpeta)) {
                mkdir($rutaCarpeta, 0775, true);
            }

            $logo->moveTo($rutaFinal);

            // Opcional: borrar logo anterior
            if (!empty($empresa->img_logo_url)) {
                $rutaAnterior = __DIR__ . '/../../../public' . $empresa->img_logo_url;

                if (file_exists($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }

            $empresa->img_logo_url = '/uploads/empresas/logos/' . $nombreArchivo;
            $empresa->save();

            return $this->jsonResponse($response, [
                'estatus' => true,
                'mensaje' => 'Logo actualizado correctamente',
                'logo_empresa' => $empresa->logo_empresa
            ]);

            die(json_encode($datos));
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res, 500);
    }

    /*  INICIALIZACIÓN DE FUNCIÓN

    public function nombre(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
    */
    public function obtenerPregPerso(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_empresa'])){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($datos['id_empresa'])){
                    array_push($res['mensajes_error'], 'El id de la empresa no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                $empresa = PregPersoEmpModel::consultarPregPersoXEmpresa($datos['id_empresa']);
                $res['data'] = $empresa ?? [];
                if($res['data']){
                    $res['mensaje'] = 'Datos encontrados.';
                }else{
                    $res['mensaje'] = 'Sin datos encontrados.';
                }
            }
            
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    /*
    public function registrarPreguntas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $helper = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            $preguntas_format = [];
            $opciones_format = [];
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $preguntas = (isset($datos['preguntas'])) ? $datos['preguntas'] : [];

            if(empty($preguntas)){
                array_push($res['mensajes_error'], 'Las preguntas no se obtuvieron.');
            }
            if($id_empresa == 0){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($id_empresa)){
                    array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }

            if ($res['estatus'] == 1) {

                foreach ($preguntas as $respuesta) {

                    $opciones_format = [];

                    $titulo_pregunta = trim($respuesta['titulo_pregunta'] ?? '');
                    $descripcion = trim($respuesta['descripcion'] ?? '');
                    $placeholder = trim($respuesta['placeholder'] ?? '');
                    $condicional = trim($respuesta['condicional'] ?? 0);
                    $valor_esperado_condicional = trim($respuesta['valor_esperado_condicional'] ?? '');
                    $respuesta_requerida = $respuesta['respuesta_requerida'] ?? false;
                    $id_tipo_respuesta = $respuesta['id_tipo_respuesta'] ?? 0;
                    $opciones_respuesta = $respuesta['opciones_respuesta'] ?? [];

                    if ($titulo_pregunta === '') {
                        $res['mensajes_error'][] = 'El título de la pregunta es requerido.';
                    }

                    if (empty($id_tipo_respuesta)) {
                        $res['mensajes_error'][] = 'El tipo de pregunta es requerido.';
                        continue;
                    }

                    if (!is_numeric($id_tipo_respuesta)) {
                        $res['mensajes_error'][] = 'El tipo de respuesta debe ser numérico.';
                        continue;
                    }

                    $id_tipo_respuesta = (int) $id_tipo_respuesta;

                    if (in_array($id_tipo_respuesta, [5, 6, 7], true)) {

                        if (empty($opciones_respuesta) || !is_array($opciones_respuesta)) {
                            $res['mensajes_error'][] = 'No se encontraron opciones para respuesta.';
                            continue;
                        }

                        foreach ($opciones_respuesta as $opcion) {
                            $texto = trim($opcion['texto'] ?? '');
                            $valor = $texto !== '' ? $helper->generarValorOpcion($texto) : '';

                            if ($texto === '') {
                                $res['mensajes_error'][] = 'El texto de la opción es requerido.';
                            }

                            if ($valor === '') {
                                $res['mensajes_error'][] = 'El valor de la opción es requerido.';
                            }

                            $opciones_format[] = [
                                'texto' => $texto,
                                'valor' => $valor
                            ];
                        }
                    }

                    $preguntas_format[] = [
                        'titulo_pregunta' => $titulo_pregunta,
                        'id_tipo_respuesta' => $id_tipo_respuesta,
                        'opciones_respuesta' => $opciones_format
                    ];
                }

                if (!empty($res['mensajes_error'])) {
                    $res['estatus'] = 0;
                    $res['mensaje'] = 'Error en la validación de preguntas.';
                } else {
                    $res['mensaje'] = 'Preguntas validadas correctamente.';
                    $res['data'] = $preguntas_format;
                }
            }
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }*/

    public function registrarPreguntas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];

            $datos = json_decode($request->getBody()->getContents(), true);
            $preguntas = $datos['preguntas'];
            $total_datos_registrados = count($preguntas);
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $errores = [];
            foreach($preguntas as $index => $pregunta){
                $ultimo_orden = PregPersoEmpModel::where('id_empresa', $pregunta['id_empresa'])
                    ->orderBy('orden', 'DESC')
                    ->select('orden')
                    ->first();

                $errores['pregunta_'.$index] = [];

                $titulo_pregunta = (isset($pregunta['titulo_empresa'])) ? trim($pregunta['titulo_pregunta']) : '';
                $descripcion = (isset($pregunta['descripcion'])) ? trim($pregunta['descripcion']) : '';
                $placeholder = (isset($pregunta['placeholder'])) ? trim($pregunta['placeholder']) : '';
                $id_tipo_campo = (isset($pregunta['id_tipo_campo'])) ? $pregunta['id_tipo_campo'] : 0;
                $id_condicional = (isset($pregunta['id_condicional'])) ? $pregunta['id_condicional'] : 0;
                $valor_esperado = (isset($pregunta['valor_esperado'])) ? trim($pregunta['valor_esperado']) : '';
                $respuesta_requerida = (isset($pregunta['respuesta_requerida'])) ? trim($pregunta['respuesta_requerida']) : FALSE;

                if(empty($titulo_pregunta)){
                    array_push($errores['pregunta'.$index], 'El titulo de la pregunta es requerida');
                }

                if(empty($id_tipo_campo)){
                    array_push($errores['pregunta'.$index], 'El tipo de campo es requerido');
                }

                $proximo_orden = (isset($ultimo_orden['orden'])) ?$ultimo_orden['orden'] + 1 : 1;
                $pregunta = PregPersoEmpModel::create([
                    'id_empresa' => $datos['id_empresa'],
                    'titulo_pregunta' => $titulo_pregunta,
                    'descripcion' => $descripcion,
                    'placeholder' => $placeholder,
                    'id_tipo_campo' => $id_tipo_campo,
                    'id_condicional'=> $id_condicional,
                    'valor_esperado'=> $valor_esperado,
                    'respuesta_requerida'=> $respuesta_requerida,
                    'orden' => $proximo_orden
                 ]);

            }

            DB::BeginTransaction();

            
            
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
}
?>