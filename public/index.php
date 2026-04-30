<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Illuminate\Database\Capsule\Manager as Capsule;
use Slim\Routing\RouteCollectorProxy;

require __DIR__ . '/../vendor/autoload.php';


require __DIR__ . '/../config/variables_globales.php';
$appConfig = require __DIR__ . '/../config/app.php';
$dbConfig  = require __DIR__ . '/../config/database.php';

date_default_timezone_set($appConfig['timezone']);

$app = AppFactory::create();

$errorMiddleware = $app->addErrorMiddleware(
    $appConfig['displayErrorDetails'],
    true,
    true
);
$twig = Twig::create(__DIR__ . '/../app/views', [
    'cache' => false
]);

$app->add(TwigMiddleware::create($app, $twig));

$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => $dbConfig['driver'],
    'host'      => $dbConfig['host'],
    'port'      => $dbConfig['port'],
    'database'  => $dbConfig['database'],
    'username'  => $dbConfig['username'],
    'password'  => $dbConfig['password'],
    'charset'   => $dbConfig['charset'],
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

require __DIR__ . "/../routes/web.php";

require __DIR__ . "/../routes/api.php";

$app->get('/', function (Request $request, Response $response) {
    $response->getBody()->write('Index');
    return $response;
});

$app->run();
