<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Comment;

use PDO;

final readonly class CommentRepository
{
    public function __construct(private PDO $db) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function forNews(int $newsId): array
    {
        $statement = $this->db->prepare(
            'SELECT id, comment_text, author, date FROM comments WHERE post_id = :news_id ORDER BY id ASC',
        );
        $statement->bindValue(':news_id', $newsId, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * @param array{author: string, author_mail: string, author_website: string, comment_text: string} $fields
     */
    public function add(int $newsId, array $fields): int
    {
        $this->db->prepare(
            'INSERT INTO comments (post_id, comment_text, author, author_mail, author_website)'
            . ' VALUES (:post_id, :comment_text, :author, :author_mail, :author_website)',
        )->execute($fields + ['post_id' => $newsId]);

        return (int) $this->db->lastInsertId();
    }
}
