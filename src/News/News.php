<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\News;

use DateTimeImmutable;

/**
 * @phpstan-type NewsRow array{id: int|string, title: string, short_content: string, content: string, author_name: string, date: string}
 */
final readonly class News
{
    public function __construct(
        public int $id,
        public string $title,
        public string $summary,
        public string $content,
        public string $authorName,
        public DateTimeImmutable $publishedAt,
    ) {}

    /**
     * @param NewsRow $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['title'],
            $row['short_content'],
            $row['content'],
            $row['author_name'],
            new DateTimeImmutable($row['date']),
        );
    }
}
