<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit\Validation;

use Okarabudka\NewsPortal\Comment\CommentForm;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\News\NewsForm;
use PHPUnit\Framework\TestCase;

final class FormTest extends TestCase
{
    public function testAValidCommentHasNoErrors(): void
    {
        $form = CommentForm::fromRequest(new Request('POST', '/news/view/1', [
            'name' => ' Anna ',
            'email' => 'anna@example.com',
            'url' => '',
            'comment' => 'Nice article.',
        ]));

        self::assertSame('Anna', $form->name);
        self::assertSame([], $form->validate());
    }

    public function testAnEmptyCommentFormReportsEveryRequiredField(): void
    {
        self::assertSame(
            ['name' => 'Enter your name.', 'email' => 'Enter your email address.', 'comment' => 'Write a comment.'],
            new CommentForm()->validate(),
        );
    }

    public function testACommentRejectsAnInvalidEmailAndWebsiteAndATooLongText(): void
    {
        $errors = new CommentForm('Anna', 'anna', 'javascript:alert(1)', str_repeat('x', 2001))->validate();

        self::assertSame(['email', 'url', 'comment'], array_keys($errors));
    }

    public function testAnEmptyNewsFormReportsEveryField(): void
    {
        self::assertSame(['author_name', 'title', 'short_content', 'content'], array_keys(new NewsForm()->validate()));
    }

    public function testAValidNewsFormHasNoErrors(): void
    {
        self::assertSame([], new NewsForm('Title', 'Summary', 'Text', 'Anna')->validate());
    }
}
