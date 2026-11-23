<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Core;

class Router
{
    /** @var array<string, string> */
    private array $routes;

    public function __construct()
    {
        $this->routes = include ROOT . '/config/routes.php';
    }

    private function getURI(): string
    {
        // Only the path takes part in routing; a query string must not change the matched route.
        return trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    }

    public function run(): void
    {
        $uri = $this->getURI();

        foreach ($this->routes as $uriPattern => $path) {
            // Anchored: the empty home pattern used to match every URI.
            if (preg_match("~^$uriPattern$~", $uri)) {
                $internalRoute = preg_replace("~^$uriPattern$~", $path, $uri);
                $segments = explode('/', $internalRoute);

                $controllerName = 'Okarabudka\\NewsPortal\\Controller\\' . ucfirst(array_shift($segments)) . 'Controller';
                $actionName = 'action' . ucfirst(array_shift($segments));
                // Route parameters are numeric ids; strict types need them as int.
                $params = array_map('intval', $segments);

                $controller = new $controllerName();
                $controller->$actionName(...$params);

                return;
            }
        }

        http_response_code(404);
        echo 'Page not found';
    }
}
