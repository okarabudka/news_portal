<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Comment;

use PDO;

/**
 * @phpstan-import-type CommentRow from Comment
 */
final readonly class CommentRepository
{
    public function __construct(private PDO $db) {}

    /**
     * @return list<Comment>
     */
    public function forNews(int $newsId): array
    {
        $statement = $this->db->prepare(
            'SELECT id, post_id, author, comment_text, date FROM comments WHERE post_id = :news_id ORDER BY id ASC',
        );
        $statement->bindValue(':news_id', $newsId, PDO::PARAM_INT);
        $statement->execute();

        /** @var list<CommentRow> $rows */
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(Comment::fromRow(...), $rows);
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
