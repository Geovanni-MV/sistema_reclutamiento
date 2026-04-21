<?php
use App\Controllers\Catalogos\GeneroController;
use App\Controllers\HomeController;
use App\Controllers\Seguridad\AuthController;
use App\Controllers\Seguridad\UsuarioController;
/*
$app->get('/usuarios', function ($request, $response) use ($twig) {
    
    return $twig->render($response, 'usuarios/usuarios.twig', [
        'templateName' => 'Lista de usuarios'
    ]);
});
*/
$app->get('/genero', GeneroController::class . ":renderModule")->setName('view.genero');
$app->get('/usuarios', UsuarioController::class . ":usuariosView")->setName('view.genero');
$app->get('/home', HomeController::class . ":home")->setName('view.home');
$app->get('/registro', AuthController::class . ":registerView")->setName('view.registro');
$app->post('/registro', AuthController::class . ":registro")->setName('auth.registro');

$app->get('/login', AuthController::class . ":loginView")->setName('view.login');
$app->post('/login', AuthController::class . ":loginAuth")->setName('auth.login');

?>