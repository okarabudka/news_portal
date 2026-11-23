<?php

// Front controller

ini_set('display_errors', 1);
error_reporting(E_ALL);

define('ROOT', __DIR__);
require ROOT . '/vendor/autoload.php';

$router = new Okarabudka\NewsPortal\Core\Router();
$router->run();
