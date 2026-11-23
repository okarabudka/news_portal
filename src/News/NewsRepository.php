<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\News;

use PDO;

final readonly class NewsRepository
{
    public function __construct(private PDO $db) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function latest(int $limit): array
    {
        $statement = $this->db->prepare(
            'SELECT id, title, date, author_name, short_content FROM news ORDER BY id ASC LIMIT :limit',
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM news WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array{title: string, short_content: string, content: string, author_name: string} $fields
     */
    public function add(array $fields): int
    {
        $this->db->prepare(
            'INSERT INTO news (title, short_content, content, author_name)'
            . ' VALUES (:title, :short_content, :content, :author_name)',
        )->execute($fields);

        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM news WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }
}
