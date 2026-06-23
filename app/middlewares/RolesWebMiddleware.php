<?php

namespace App\Middlewares;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Psr7\Response as SlimResponse;
use App\Middlewares\BaseMiddleware;

class RolesWebMiddleware extends BaseMiddleware
{
    private array $roles;

    public function __construct(array $roles)
    {
        $this->roles = $roles;
    }

    public function __invoke($request, $handler)
    {
        $user = $this->getUser();

        // No autenticado
        if (!$user) {
            return (new SlimResponse())
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        $rol = $user['id_tipo_rol'] ?? null;

        // Sin rol o no autorizado
        if (empty($rol) || !in_array($rol, $this->roles)) {
            return (new SlimResponse())
                ->withHeader('Location', '/sin-permisos')
                ->withStatus(302);
        }

        return $handler->handle($request);
    }
}