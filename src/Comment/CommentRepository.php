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

    public function find(int $id): ?Comment
    {
        $statement = $this->db->prepare('SELECT id, post_id, author, comment_text, date FROM comments WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        /** @var CommentRow|false $row */
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : Comment::fromRow($row);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM comments WHERE id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }

    public function add(int $newsId, CommentForm $form): int
    {
        $this->db->prepare(
            'INSERT INTO comments (post_id, comment_text, author, author_mail, author_website)'
            . ' VALUES (:post_id, :comment_text, :author, :author_mail, :author_website)',
        )->execute([
            'post_id' => $newsId,
            'comment_text' => $form->text,
            'author' => $form->name,
            'author_mail' => $form->email,
            'author_website' => $form->website,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
