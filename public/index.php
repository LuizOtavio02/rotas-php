<?php

use app\router\Router;
use app\router\Routes;

require '../vendor/autoload.php';

session_start();

$routes = new Routes;
$routes->addRoutes('get', '/','HomeController@index');
$routes->addRoutes('get', '/cliente','HomeController@index');
$routes->addRoutes('post', '/cliente', 'ClienteController@index');

$router = new Router($routes);
$router->init();




?>