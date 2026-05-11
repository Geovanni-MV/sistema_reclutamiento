<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Illuminate\Database\Capsule\Manager as Capsule;
use Slim\Routing\RouteCollectorProxy;

require __DIR__ . '/../vendor/autoload.php';


require __DIR__ . '/../Config/VariablesGlobales.php';
$appConfig = require __DIR__ . '/../Config/App.php';
$dbConfig  = require __DIR__ . '/../Config/Database.php';

date_default_timezone_set($appConfig['timezone']);

$app = AppFactory::create();

$errorMiddleware = $app->addErrorMiddleware(
    $appConfig['displayErrorDetails'],
    true,
    true
);
$twig = Twig::create(__DIR__ . '/../App/Views', [
    'cache' => false
]);

$app->add(TwigMiddleware::create($app, $twig));
$twig->getEnvironment()->addGlobal('app_name', 'Sistema de Reclutamiento');
$twig->getEnvironment()->addGlobal('base_path', 'http://localhost:8888');
$twig->getEnvironment()->addGlobal('asset_url', '/assets');
$twig->getEnvironment()->addGlobal('componentes_path', 'componentes');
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

require __DIR__ . "/../Routes/Web.php";

require __DIR__ . "/../Routes/Api.php";

$app->get('/', function (Request $request, Response $response) {
    $response->getBody()->write('Index');
    return $response;
});

$app->run();
