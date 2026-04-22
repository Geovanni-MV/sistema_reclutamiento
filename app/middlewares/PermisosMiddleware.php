<?php
namespace App\Middlewares;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class PermisosMiddleware{
    protected string $permiso;

    public function __construct(string $permiso)
    {
        $this->permiso = $permiso;
    }

    public function __invoke(Request $request, Handler $handler): Response
    {
        if(AUTH_SYSTEM){
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            $permisos_usuario = $_SESSION['permisos'] ?? [];

            if (!in_array($this->permiso, $permisos_usuario)) {
                $response = new SlimResponse();
                $response->getBody()->write('No tienes permisos para acceder a este recurso.');
                return $response->withStatus(403);
            }
        }

        return $handler->handle($request);
    }
}
?>