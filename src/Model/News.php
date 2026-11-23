<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Model;

use Okarabudka\NewsPortal\Core\Db;
use PDO;

class News
{
    /**
     * @return array<string, mixed>|null
     */
    public static function getNewsItemByID(int $id): ?array
    {
        $db = Db::getConnection();
        $result = $db->prepare('SELECT * FROM news WHERE id = :id');
        $result->bindValue(':id', $id, PDO::PARAM_INT);
        $result->execute();

        $newsItem = $result->fetch(PDO::FETCH_ASSOC);

        return $newsItem === false ? null : $newsItem;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function getAllNews(): array
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT id, title, date, author_name, short_content FROM news ORDER BY id ASC LIMIT 10');

        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param array{title: string, short_content: string, content: string, author_name: string} $options
     */
    public static function createNews(array $options): int
    {
        $db = Db::getConnection();
        $result = $db->prepare(
            'INSERT INTO news (title, short_content, content, author_name)'
            . ' VALUES (:title, :short_content, :content, :author_name)',
        );
        $result->execute($options);

        return (int) $db->lastInsertId();
    }

    public static function deleteNewsById(int $id): void
    {
        $db = Db::getConnection();
        $result = $db->prepare('DELETE FROM news WHERE id = :id');
        $result->bindValue(':id', $id, PDO::PARAM_INT);
        $result->execute();
    }
}
