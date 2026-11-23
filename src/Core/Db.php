<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Core;

use PDO;

class Db
{
    public static function getConnection(): PDO
    {
        /** @var array{host: string, port: string, dbname: string, user: string, password: string} $params */
        $params = include ROOT . '/config/db_params.php';

        $dsn = "mysql:host={$params['host']};port={$params['port']};dbname={$params['dbname']};charset=utf8mb4";

        return new PDO($dsn, $params['user'], $params['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }
}
