<?php

namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteContext;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\UsuariosModel;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Seguridad\TiposUsuariosModel;

use Slim\Views\Twig;

class AuthController extends BaseController {
    //Funcion que manda a la vista de login
    public function loginView(Request $request, Response $response, $args){
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', []);
    }
    /**
     * Funcion de login
     */
    public function loginAuth(Request $request, Response $response, $args)
    {
        $code = 200;
        $detalles_campos = [];

        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];

        try {

            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);

            $email = $datos_obtenidos['correo_electronico'] ?? '';
            $clave = $datos_obtenidos['clave'] ?? '';

            if (empty($email)) {
                $detalles_campos[] = [
                    "campo" => "correo_electronico",
                    "mensaje" => "El correo electrónico es obligatorio"
                ];
            }

            if (empty($clave)) {
                $detalles_campos[] = [
                    "campo" => "clave",
                    "mensaje" => "La clave es obligatoria"
                ];
            }

            if (count($detalles_campos) > 0) {
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }

            if ($res['estatus']) {

                $usuario = UsuariosModel::where('correo_electronico', $email)->first();

                if (!$usuario) {
                    $res['estatus'] = false;
                    $res['mensaje'] = "El usuario no existe.";
                    $code = 404;
                } else {

                    if (!password_verify($clave, $usuario->clave_hash)) {
                        $res['estatus'] = false;
                        $res['mensaje'] = "Credenciales incorrectas.";
                        $code = 401;
                    } else {

                        // 🚀 INICIAR SESIÓN
                        if (session_status() === PHP_SESSION_NONE) {
                            session_start();
                        }

                        $_SESSION['usuario'] = [
                            'id_usuario' => $usuario->id_usuario,
                            'nombres' => $usuario->nombres ?? '',
                            'apellidos' => $usuario->apellidos ?? '',
                            'correo_electronico' => $usuario->correo_electronico,
                            'telefono' => $usuario->telefono,
                            'empresa' => EmpresasModel::where('id_empresa', '=', $usuario->id_empresa)->select('nombre_empresa')->first(),
                            'telefono' => $usuario->telefono,
                            'id_tipo_usuario' => $usuario->id_tipo_usuario ?? null,
                            'id_tipo_usuario' => TiposUsuariosModel::where('id_tipo_usuario', '=', $usuario->id_tipo_usuario)->select('nombre_tipo_usuario')->first()
                        ];

                        $res['estatus'] = true;
                        $res['mensaje'] = "Login exitoso";
                        $res['data'] = $_SESSION['usuario'];
                        $code = 200;
                    }
                }
            }

        } catch (\Throwable $e) {

            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el administrador.";
            $code = 500;

            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" => [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }

        $response->getBody()->write(json_encode($res));
        return $response->withHeader('Content-Type', 'application/json')
                        ->withStatus($code);
    }
    //Funcion para logout, elimina el inicio de sesión
    public function logout(Request $request, Response $response, $args){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        $routeParser = RouteContext::fromRequest($request)->getRouteParser();

        return $response
            ->withHeader('Location', $routeParser->urlFor('view.login'))
            ->withStatus(302);
    }
}

?>