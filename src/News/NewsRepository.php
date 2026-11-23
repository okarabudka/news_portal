<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\News;

use PDO;

/**
 * @phpstan-import-type NewsRow from News
 */
final readonly class NewsRepository
{
    private const string COLUMNS = 'id, title, short_content, content, author_name, date';

    public function __construct(private PDO $db) {}

    /**
     * @return list<News>
     */
    public function latest(int $limit): array
    {
        $statement = $this->db->prepare('SELECT ' . self::COLUMNS . ' FROM news ORDER BY id ASC LIMIT :limit');
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        /** @var list<NewsRow> $rows */
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(News::fromRow(...), $rows);
    }

    public function find(int $id): ?News
    {
        $statement = $this->db->prepare('SELECT ' . self::COLUMNS . ' FROM news WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        /** @var NewsRow|false $row */
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : News::fromRow($row);
    }

    public function add(NewsForm $form): int
    {
        $this->db->prepare(
            'INSERT INTO news (title, short_content, content, author_name)'
            . ' VALUES (:title, :short_content, :content, :author_name)',
        )->execute([
            'title' => $form->title,
            'short_content' => $form->summary,
            'content' => $form->content,
            'author_name' => $form->authorName,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM news WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }
}
