<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Security;

use Okarabudka\NewsPortal\Session\Session;

/**
 * One random token per session (synchronizer token pattern); every form sends it back in FIELD.
 */
final readonly class CsrfToken
{
    public const string FIELD = '_csrf';
    private const string SESSION_KEY = 'csrf_token';

    public function __construct(private Session $session) {}

    public function value(): string
    {
        $token = $this->session->get(self::SESSION_KEY);
        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            $this->session->set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    public function isValid(string $submitted): bool
    {
        $token = $this->session->get(self::SESSION_KEY);

        return is_string($token) && $submitted !== '' && hash_equals($token, $submitted);
    }
}
