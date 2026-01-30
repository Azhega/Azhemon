<?php

// CORS headers - handle OPTIONS requests first
header('Access-Control-Allow-Origin: http://localhost:8089');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PATCH, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'vendor/autoload.php';
require_once __DIR__ . '/src/models/SqlConnect.php';
require_once __DIR__ . '/src/utils/JWT.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use back\Router;
use back\controllers\{
  AuthController,
  RoleController,
  PlayerController,
  TeamController,
  TeamPokemonController,
  TeamPokemonMoveController
};

$controllers = [
  AuthController::class,
	RoleController::class,
  PlayerController::class,
  TeamController::class,
  TeamPokemonController::class,
  TeamPokemonMoveController::class
];

$router = new Router();
$router->registerControllers($controllers);
$router->run();