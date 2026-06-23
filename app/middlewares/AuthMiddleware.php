<?php
namespace App\Middlewares;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware{
    
    public function __invoke(Request $request, Handler $handler){
        if(AUTH_SYSTEM){
            if(session_status() !== PHP_SESSION_ACTIVE){
                session_start();
            }
            if(empty($_SESSION['usuario'])){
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