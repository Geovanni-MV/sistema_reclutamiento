<?php
namespace App\Middlewares;
class BaseMiddleware
{
    protected function getUser()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return $_SESSION['usuario'] ?? null;
    }

    protected function getRole()
    {
        $user = $this->getUser();
        return $user['rol']['id_rol'] ?? null;
    }
}
?>