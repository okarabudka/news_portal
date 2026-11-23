<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Core;

class Router
{
    /**
     * @param array<string, string> $routes      URI pattern => controller/action/parameters
     * @param array<string, object> $controllers controller name in the route => ready-made instance
     */
    public function __construct(
        private readonly array $routes,
        private readonly array $controllers,
    ) {}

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

                $controller = $this->controllers[array_shift($segments)];
                $actionName = 'action' . ucfirst(array_shift($segments));
                // Route parameters are numeric ids; strict types need them as int.
                $params = array_map('intval', $segments);

                $controller->$actionName(...$params);

                return;
            }
        }

        http_response_code(404);
        echo 'Page not found';
    }
}
