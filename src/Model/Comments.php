<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Model;

use Okarabudka\NewsPortal\Core\Db;
use PDO;

class Comments
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function getCommentsList(int $newsId): array
    {
        $db = Db::getConnection();
        $result = $db->prepare('SELECT id, comment_text, author, date FROM comments WHERE post_id = :id ORDER BY id ASC');
        $result->bindValue(':id', $newsId, PDO::PARAM_INT);
        $result->execute();

        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param array{author: string, author_mail: string, author_website: string, comment_text: string} $options
     */
    public static function createComment(array $options, int $newsId): int
    {
        $db = Db::getConnection();
        $result = $db->prepare(
            'INSERT INTO comments (post_id, comment_text, author, author_mail, author_website)'
            . ' VALUES (:post_id, :comment_text, :author, :author_mail, :author_website)',
        );
        $result->execute($options + ['post_id' => $newsId]);

        return (int) $db->lastInsertId();
    }
}
