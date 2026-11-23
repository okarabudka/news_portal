<?php

declare(strict_types=1);

// Credentials come from the environment; nothing secret is committed.
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '3306',
    'dbname' => getenv('DB_NAME') ?: 'news_portal',
    'user' => getenv('DB_USER') ?: 'news_portal',
    'password' => getenv('DB_PASSWORD') ?: '',
];
