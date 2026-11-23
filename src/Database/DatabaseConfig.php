<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Database;

use PDO;

final readonly class DatabaseConfig
{
    public function __construct(
        public string $dsn,
        public string $user,
        public string $password,
    ) {}

    /**
     * @param array<string, string> $env usually getenv()
     */
    public static function fromEnvironment(array $env): self
    {
        $host = $env['DB_HOST'] ?? 'localhost';
        $port = $env['DB_PORT'] ?? '3306';
        $name = $env['DB_NAME'] ?? 'news_portal';

        return new self(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            $env['DB_USER'] ?? 'news_portal',
            $env['DB_PASSWORD'] ?? '',
        );
    }

    public function connect(): PDO
    {
        return new PDO($this->dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
