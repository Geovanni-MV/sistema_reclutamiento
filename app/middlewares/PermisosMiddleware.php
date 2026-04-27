<?php
namespace App\Middlewares;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;
use App\Models\Seguridad\PermisosAccionModel;

class PermisosMiddleware{
    protected string $id_menu;
    protected string $id_tipo_accion;

    public function __construct(int $id_menu, int $id_tipo_accion)
    {
        $this->id_menu = $id_menu;
        $this->id_tipo_accion = $id_tipo_accion;
    }

    public function __invoke(Request $request, Handler $handler): Response
    {
        
        if(AUTH_SYSTEM){
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            //Validacion de permiso
            $validacion = PermisosAccionModel::validarPermiso($_SESSION['usuario']['id_usuario'], $this->id_menu, $this->id_tipo_accion);
            if(empty($validacion)){
                $response = new SlimResponse();
                return $response
                    ->withHeader('Location', '/login')
                    ->withStatus(302);
            }
        }
        return $handler->handle($request);
    }
}
?>