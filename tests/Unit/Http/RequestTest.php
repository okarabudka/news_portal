<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit\Http;

use Okarabudka\NewsPortal\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function uris(): iterable
    {
        yield 'root' => ['/', '/'];
        yield 'empty' => ['', '/'];
        yield 'query string' => ['/news/index?page=2', '/news/index'];
        yield 'trailing slash' => ['/news/view/1/', '/news/view/1'];
    }

    #[DataProvider('uris')]
    public function testNormalizesThePath(string $uri, string $expected): void
    {
        self::assertSame($expected, Request::normalizePath($uri));
    }

    public function testReturnsTrimmedTextFieldsAndEmptyStringsForEverythingElse(): void
    {
        $request = new Request('POST', '/', ['name' => "  Anna \n", 'tags' => ['a', 'b']]);

        self::assertSame('Anna', $request->post('name'));
        self::assertSame('', $request->post('tags'));
        self::assertSame('', $request->post('missing'));
    }
}
