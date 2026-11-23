<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Session;

interface Session
{
    public function get(string $key): mixed;

    public function set(string $key, mixed $value): void;

    public function remove(string $key): void;

    /**
     * New session id, same data: call it whenever the privilege level changes (login, logout).
     */
    public function regenerate(): void;
}
