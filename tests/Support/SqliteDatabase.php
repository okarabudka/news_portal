<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Support;

use PDO;

/**
 * A fresh in-memory SQLite database with the tables of database/schema.sql, so tests need neither MariaDB nor network.
 */
final class SqliteDatabase
{
    public static function create(): PDO
    {
        $db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec(<<<'SQL'
            CREATE TABLE news (
                id            INTEGER PRIMARY KEY AUTOINCREMENT,
                title         VARCHAR(255) NOT NULL,
                short_content TEXT         NOT NULL,
                content       TEXT         NOT NULL,
                author_name   VARCHAR(100) NOT NULL,
                date          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
            SQL);
        $db->exec(<<<'SQL'
            CREATE TABLE comments (
                id             INTEGER PRIMARY KEY AUTOINCREMENT,
                post_id        INTEGER      NOT NULL REFERENCES news (id) ON DELETE CASCADE,
                comment_text   TEXT         NOT NULL,
                author         VARCHAR(100) NOT NULL,
                author_mail    VARCHAR(255) NOT NULL,
                author_website VARCHAR(255) NOT NULL DEFAULT '',
                date           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
            SQL);

        return $db;
    }
}
