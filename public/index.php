<?php

declare(strict_types=1);

use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\Controller\NewsController;
use Okarabudka\NewsPortal\Core\Router;
use Okarabudka\NewsPortal\Database\DatabaseConfig;
use Okarabudka\NewsPortal\News\NewsRepository;

// Front controller: the only PHP file inside the document root.

// The built-in server serves existing files itself when the router script returns false.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

ini_set('display_errors', '1');
error_reporting(E_ALL);

define('ROOT', dirname(__DIR__));
require ROOT . '/vendor/autoload.php';

// Composition root: the only place that creates services and wires them together.
$db = DatabaseConfig::fromEnvironment(getenv())->connect();
$controllers = [
    'news' => new NewsController(new NewsRepository($db), new CommentRepository($db)),
];

$router = new Router(require ROOT . '/config/routes.php', $controllers);
$router->run();
