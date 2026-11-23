<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Http;

use Closure;

/**
 * Maps method + path to a handler. Path placeholders like {id} match one or more digits.
 */
final class Router
{
    /** @var array<string, array<string, Closure(Request, array<string, string>): Response>> path regex => method => handler */
    private array $routes = [];

    /**
     * @param Closure(Request, array<string, string>): Response $handler
     */
    public function get(string $path, Closure $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /**
     * @param Closure(Request, array<string, string>): Response $handler
     */
    public function post(string $path, Closure $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * @return Response|null null when no route matches the path
     */
    public function dispatch(Request $request): ?Response
    {
        foreach ($this->routes as $regex => $handlers) {
            if (preg_match($regex, $request->path, $matches) !== 1) {
                continue;
            }

            $handler = $handlers[$request->method] ?? null;
            if ($handler === null) {
                return new Response('Method not allowed', 405, [
                    'Content-Type' => 'text/plain; charset=UTF-8',
                    'Allow' => implode(', ', array_keys($handlers)),
                ]);
            }

            $params = array_filter($matches, is_string(...), ARRAY_FILTER_USE_KEY);

            return $handler($request, $params);
        }

        return null;
    }

    /**
     * @param Closure(Request, array<string, string>): Response $handler
     */
    private function add(string $method, string $path, Closure $handler): void
    {
        $regex = '~^' . preg_replace('~\\\{(\w+)\\\}~', '(?P<$1>\d+)', preg_quote($path, '~')) . '$~';
        $this->routes[$regex][$method] = $handler;
    }
}
