<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Integration;

use Okarabudka\NewsPortal\Comment\CommentForm;
use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\News\NewsForm;
use Okarabudka\NewsPortal\News\NewsRepository;
use Okarabudka\NewsPortal\Tests\Support\SqliteDatabase;
use PHPUnit\Framework\TestCase;

final class RepositoryTest extends TestCase
{
    private NewsRepository $news;
    private CommentRepository $comments;

    protected function setUp(): void
    {
        $db = SqliteDatabase::create();
        $this->news = new NewsRepository($db);
        $this->comments = new CommentRepository($db);
    }

    public function testStoresAndFindsNews(): void
    {
        $id = $this->news->add(new NewsForm('Title', 'Summary', "Line 1\nLine 2", 'Anna'));

        $news = $this->news->find($id);

        self::assertNotNull($news);
        self::assertSame($id, $news->id);
        self::assertSame('Title', $news->title);
        self::assertSame('Summary', $news->summary);
        self::assertSame("Line 1\nLine 2", $news->content);
        self::assertSame('Anna', $news->authorName);
        self::assertNull($this->news->find($id + 1));
    }

    public function testListsTheOldestNewsFirstUpToTheLimit(): void
    {
        foreach (['First', 'Second', 'Third'] as $title) {
            $this->news->add(new NewsForm($title, 'Summary', 'Text', 'Anna'));
        }

        $titles = array_map(static fn($news): string => $news->title, $this->news->latest(2));

        self::assertSame(['First', 'Second'], $titles);
    }

    public function testStoresCommentsPerNewsAndDeletesSingleComments(): void
    {
        $first = $this->news->add(new NewsForm('First', 'Summary', 'Text', 'Anna'));
        $second = $this->news->add(new NewsForm('Second', 'Summary', 'Text', 'Anna'));
        $kept = $this->comments->add($first, new CommentForm('Lena', 'lena@example.com', '', 'First!'));
        $deleted = $this->comments->add($first, new CommentForm('Tom', 'tom@example.com', 'https://example.com', 'Second'));
        $this->comments->add($second, new CommentForm('Max', 'max@example.com', '', 'Other article'));

        $this->comments->delete($deleted);

        $comments = $this->comments->forNews($first);
        self::assertCount(1, $comments);
        self::assertSame($kept, $comments[0]->id);
        self::assertSame($first, $comments[0]->newsId);
        self::assertSame('Lena', $comments[0]->author);
        self::assertSame('First!', $comments[0]->text);
        self::assertNull($this->comments->find($deleted));
    }

    public function testDeletingNewsDeletesItsComments(): void
    {
        $id = $this->news->add(new NewsForm('Title', 'Summary', 'Text', 'Anna'));
        $comment = $this->comments->add($id, new CommentForm('Lena', 'lena@example.com', '', 'Hi'));

        $this->news->delete($id);

        self::assertNull($this->news->find($id));
        self::assertNull($this->comments->find($comment));
    }
}
