<?php

namespace App\Middlewares;

use Slim\Psr7\Response;
use App\Middlewares\BaseMiddleware;

class RolesApiMiddleware extends BaseMiddleware
{
    private array $roles;

    public function __construct(array $roles)
    {
        $this->roles = $roles;
    }

    public function __invoke($request, $handler)
    {
        if (AUTH_SYSTEM) {

            $user = $this->getUser();

            // No autenticado
            if (!$user) {

                $response = new Response();
                $response->getBody()->write(json_encode([
                    'estatus' => false,
                    'mensaje' => 'No autenticado',
                    'data' => []
                ]));

                return $response->withHeader('Content-Type', 'application/json')
                                ->withStatus(401);
            }

            $id_rol = $this->getRole();
            
            // Sin rol válido
            if (empty($id_rol)) {

                $response = new Response();
                $response->getBody()->write(json_encode([
                    'estatus' => false,
                    'mensaje' => 'Rol no válido',
                    'data' => []
                ]));

                return $response->withHeader('Content-Type', 'application/json')
                                ->withStatus(403);
            }
            
            // Sin permisos
            if (!in_array($id_rol, $this->roles)) {

                $response = new Response();
                $response->getBody()->write(json_encode([
                    'estatus' => false,
                    'mensaje' => 'No cuenta con permisos para realizar esta acción.',
                    'data' => []
                ]));

                return $response->withHeader('Content-Type', 'application/json')
                                ->withStatus(403);
            }
        }

        return $handler->handle($request);
    }
}