<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EscapeTest extends TestCase
{
    /**
     * @return iterable<string, array{string|int|null, string}>
     */
    public static function values(): iterable
    {
        yield 'script tag' => ['<script>alert(1)</script>', '&lt;script&gt;alert(1)&lt;/script&gt;'];
        yield 'double quote breaks no attribute' => ['" onmouseover="x', '&quot; onmouseover=&quot;x'];
        yield 'single quote breaks no attribute' => ["' onmouseover='x", '&#039; onmouseover=&#039;x'];
        yield 'ampersand' => ['Tom & Jerry', 'Tom &amp; Jerry'];
        yield 'invalid UTF-8 is replaced, not dropped' => ["a\xC3b", "a\u{FFFD}b"];
        yield 'integer' => [42, '42'];
        yield 'null' => [null, ''];
        yield 'plain text stays' => ['Grüße', 'Grüße'];
    }

    #[DataProvider('values')]
    public function testEscapesForHtmlTextAndAttributes(string|int|null $value, string $expected): void
    {
        self::assertSame($expected, e($value));
    }
}
