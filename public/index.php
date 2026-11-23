<?php

declare(strict_types=1);

// Front controller: the only PHP file inside the document root.

// The built-in server serves existing files itself when the router script returns false.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

ini_set('display_errors', '1');
error_reporting(E_ALL);

define('ROOT', dirname(__DIR__));
require ROOT . '/vendor/autoload.php';

$router = new Okarabudka\NewsPortal\Core\Router();
$router->run();
