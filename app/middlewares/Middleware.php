<?php
namespace App\Middlewares;
use App\Middlewares\RolesApiMiddleware;
use App\Middlewares\RolesWebMiddleware;
class Middleware
{
    public static function web(array $roles)
    {
        return new RolesWebMiddleware($roles);
    }

    public static function api(array $roles)
    {
        return new RolesApiMiddleware($roles);
    }
}
?>