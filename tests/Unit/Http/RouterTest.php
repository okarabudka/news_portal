<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit\Http;

use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\Http\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
        $this->router->get('/', static fn(): Response => new Response('home'));
        $this->router->get('/news/view/{id}', static fn(Request $r, array $p): Response => new Response('show ' . $p['id']));
        $this->router->post('/news/view/{id}', static fn(Request $r, array $p): Response => new Response('comment ' . $p['id']));
    }

    public function testMatchesTheHomePageOnlyExactly(): void
    {
        self::assertSame('home', $this->dispatch('GET', '/')?->body);
        self::assertNull($this->dispatch('GET', '/news'));
    }

    public function testPassesPlaceholderValuesByName(): void
    {
        self::assertSame('show 42', $this->dispatch('GET', '/news/view/42')?->body);
        self::assertSame('comment 42', $this->dispatch('POST', '/news/view/42')?->body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function pathsThatMustNotMatch(): iterable
    {
        yield 'non-numeric id' => ['/news/view/abc'];
        yield 'extra segment' => ['/news/view/1/edit'];
        yield 'prefix only' => ['/news/view/'];
        yield 'pattern text itself' => ['/news/view/{id}'];
    }

    #[DataProvider('pathsThatMustNotMatch')]
    public function testDoesNotMatchOtherPaths(string $path): void
    {
        self::assertNull($this->dispatch('GET', $path));
    }

    public function testAnswersAKnownPathWithAnUnknownMethodWith405(): void
    {
        $response = $this->dispatch('DELETE', '/news/view/1');

        self::assertNotNull($response);
        self::assertSame(405, $response->status);
        self::assertSame('GET, POST', $response->headers['Allow']);
    }

    private function dispatch(string $method, string $path): ?Response
    {
        return $this->router->dispatch(new Request($method, $path));
    }
}
