<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Support;

use Okarabudka\NewsPortal\Session\Session;

/**
 * In-memory session for tests; counts regenerations so tests can check session fixation protection.
 */
final class ArraySession implements Session
{
    public int $regenerations = 0;

    /** @var array<string, mixed> */
    private array $data = [];

    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($this->data[$key]);
    }

    public function regenerate(): void
    {
        ++$this->regenerations;
    }
}
