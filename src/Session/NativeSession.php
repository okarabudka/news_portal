<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Session;

use RuntimeException;

/**
 * PHP's session, started only when first used, so pages without forms set no cookie.
 */
final class NativeSession implements Session
{
    public function get(string $key): mixed
    {
        $this->start();

        return $_SESSION[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->start();
        $_SESSION[$key] = $value;
    }

    public function remove(string $key): void
    {
        $this->start();
        unset($_SESSION[$key]);
    }

    public function regenerate(): void
    {
        $this->start();
        session_regenerate_id(true);
    }

    private function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $started = session_start([
            'name' => 'news_portal_session',
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
            'use_strict_mode' => true,
        ]);
        if (!$started) {
            throw new RuntimeException('The session could not be started.');
        }
    }
}
