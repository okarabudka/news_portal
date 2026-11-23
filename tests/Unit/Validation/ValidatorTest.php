<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit\Validation;

use Okarabudka\NewsPortal\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    public function testKeepsOnlyTheFirstErrorPerField(): void
    {
        $errors = new Validator()
            ->required('email', '', 'required')
            ->email('email', '', 'invalid')
            ->required('name', 'Anna', 'name required')
            ->errors();

        self::assertSame(['email' => 'required'], $errors);
    }

    public function testCountsCharactersNotBytes(): void
    {
        self::assertSame([], new Validator()->maxLength('name', 'Ärger', 5, 'too long')->errors());
        self::assertSame(['name' => 'too long'], new Validator()->maxLength('name', 'Ärgern', 5, 'too long')->errors());
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function websites(): iterable
    {
        yield 'empty is allowed' => ['', true];
        yield 'https' => ['https://example.com/page', true];
        yield 'http' => ['http://example.com', true];
        yield 'javascript' => ['javascript:alert(1)', false];
        yield 'data' => ['data:text/html,<b>x</b>', false];
        yield 'ftp' => ['ftp://example.com', false];
        yield 'no scheme' => ['example.com', false];
    }

    #[DataProvider('websites')]
    public function testAcceptsOnlyHttpWebsites(string $url, bool $valid): void
    {
        $errors = new Validator()->optionalHttpUrl('url', $url, 'invalid')->errors();

        self::assertSame($valid, $errors === []);
    }

    public function testValidatesEmailAddresses(): void
    {
        self::assertSame([], new Validator()->email('email', 'anna@example.com', 'invalid')->errors());
        self::assertSame(['email' => 'invalid'], new Validator()->email('email', 'anna@', 'invalid')->errors());
    }
}
