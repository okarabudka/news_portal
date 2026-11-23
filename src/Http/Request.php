<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Http;

final readonly class Request
{
    /**
     * @param array<mixed> $post
     */
    public function __construct(
        public string $method,
        public string $path,
        private array $post = [],
    ) {}

    public static function fromGlobals(): self
    {
        $method = is_string($_SERVER['REQUEST_METHOD'] ?? null) ? $_SERVER['REQUEST_METHOD'] : 'GET';
        $uri = is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : '/';

        return new self(strtoupper($method), self::normalizePath($uri), $_POST);
    }

    /**
     * Only the path takes part in routing; the query string and a trailing slash do not change the route.
     */
    public static function normalizePath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH);

        return '/' . trim(is_string($path) ? $path : '', '/');
    }

    /**
     * A submitted text field, trimmed; missing or non-text values (e.g. name[]=x) become an empty string.
     */
    public function post(string $name): string
    {
        $value = $this->post[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }
}
