<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Comment;

use DateTimeImmutable;

/**
 * @phpstan-type CommentRow array{id: int|string, post_id: int|string, author: string, comment_text: string, date: string}
 */
final readonly class Comment
{
    public function __construct(
        public int $id,
        public int $newsId,
        public string $author,
        public string $text,
        public DateTimeImmutable $postedAt,
    ) {}

    /**
     * @param CommentRow $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (int) $row['post_id'],
            $row['author'],
            $row['comment_text'],
            new DateTimeImmutable($row['date']),
        );
    }
}
