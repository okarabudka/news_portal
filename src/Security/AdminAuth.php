<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Security;

use Okarabudka\NewsPortal\Session\Session;

/**
 * A single administrator whose credentials come from the environment. Without a password nobody can log in.
 */
final readonly class AdminAuth
{
    private const string SESSION_KEY = 'admin';

    public function __construct(
        private Session $session,
        private string $username,
        private string $password,
    ) {}

    /**
     * @param array<string, string> $env usually getenv()
     */
    public static function fromEnvironment(Session $session, array $env): self
    {
        return new self($session, $env['ADMIN_USERNAME'] ?? 'admin', $env['ADMIN_PASSWORD'] ?? '');
    }

    public function login(string $username, string $password): bool
    {
        // Both comparisons always run, in constant time, so timing does not reveal which one failed.
        $usernameMatches = hash_equals($this->username, $username);
        $passwordMatches = hash_equals($this->password, $password);
        if ($this->password === '' || !$usernameMatches || !$passwordMatches) {
            return false;
        }

        $this->session->regenerate();
        $this->session->set(self::SESSION_KEY, true);

        return true;
    }

    public function logout(): void
    {
        $this->session->remove(self::SESSION_KEY);
        $this->session->regenerate();
    }

    public function isAdmin(): bool
    {
        return $this->session->get(self::SESSION_KEY) === true;
    }
}
