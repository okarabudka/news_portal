<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Integration;

use Okarabudka\NewsPortal\Comment\CommentForm;
use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\Kernel;
use Okarabudka\NewsPortal\News\NewsForm;
use Okarabudka\NewsPortal\News\NewsRepository;
use Okarabudka\NewsPortal\Security\AdminAuth;
use Okarabudka\NewsPortal\Security\CsrfToken;
use Okarabudka\NewsPortal\Tests\Support\ArraySession;
use Okarabudka\NewsPortal\Tests\Support\SqliteDatabase;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Whole requests through the Kernel: real routes, controllers, views and repositories on SQLite.
 */
final class KernelTest extends TestCase
{
    private PDO $db;
    private ArraySession $session;
    private Kernel $kernel;
    private int $newsId;

    protected function setUp(): void
    {
        $this->db = SqliteDatabase::create();
        $this->session = new ArraySession();
        $this->kernel = new Kernel($this->db, $this->session, new AdminAuth($this->session, 'admin', 'secret'));
        $this->newsId = new NewsRepository($this->db)->add(new NewsForm('Library <b>opens</b>', 'Summary', 'Text', 'Anna'));
    }

    public function testShowsTheNewsListAndTheArticleWithEscapedContent(): void
    {
        $home = $this->get('/');
        self::assertSame(200, $home->status);
        self::assertStringContainsString('Library &lt;b&gt;opens&lt;/b&gt;', $home->body);
        self::assertStringNotContainsString('<b>opens</b>', $home->body);

        $article = $this->get("/news/view/{$this->newsId}");
        self::assertSame(200, $article->status);
        self::assertStringContainsString('<title>Library &lt;b&gt;opens&lt;/b&gt;</title>', $article->body);
        self::assertStringContainsString('No comments yet.', $article->body);
    }

    public function testAnswersUnknownPagesAndArticlesWith404(): void
    {
        self::assertSame(404, $this->get('/no/such/page')->status);
        self::assertSame(404, $this->get('/news/view/999')->status);
    }

    public function testAValidCommentIsSavedAndRedirectsToTheArticle(): void
    {
        $response = $this->post("/news/view/{$this->newsId}", [
            'name' => 'Lena',
            'email' => 'lena@example.com',
            'url' => '',
            'comment' => '<script>alert(1)</script>',
        ]);

        self::assertSame(303, $response->status);
        self::assertSame("/news/view/{$this->newsId}#comments", $response->headers['Location']);
        $article = $this->get("/news/view/{$this->newsId}")->body;
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $article);
        self::assertStringNotContainsString('<script>alert(1)', $article);
    }

    public function testAnInvalidCommentIsNotSavedAndTheFormKeepsTheInput(): void
    {
        $response = $this->post("/news/view/{$this->newsId}", ['name' => 'Lena', 'email' => 'nope', 'comment' => 'Kept text']);

        self::assertSame(422, $response->status);
        self::assertStringContainsString('Enter a valid email address.', $response->body);
        self::assertStringContainsString('value="Lena"', $response->body);
        self::assertStringContainsString('Kept text</textarea>', $response->body);
        self::assertSame([], new CommentRepository($this->db)->forNews($this->newsId));
    }

    public function testRejectsAPostWithoutAValidCsrfToken(): void
    {
        $form = ['name' => 'Lena', 'email' => 'lena@example.com', 'comment' => 'Forged'];

        self::assertSame(403, $this->post("/news/view/{$this->newsId}", $form, csrf: '')->status);
        self::assertSame(403, $this->post("/news/view/{$this->newsId}", $form, csrf: 'forged')->status);
        self::assertSame([], new CommentRepository($this->db)->forNews($this->newsId));
    }

    public function testGuestsCannotCreateOrDeleteAnything(): void
    {
        $commentId = new CommentRepository($this->db)->add($this->newsId, new CommentForm('Lena', 'lena@example.com', '', 'Hi'));

        $createForm = $this->get('/news/create/new');
        self::assertSame(303, $createForm->status);
        self::assertSame('/login', $createForm->headers['Location']);
        self::assertSame(403, $this->post('/news/create/new', ['title' => 'T', 'short_content' => 'S', 'content' => 'C', 'author_name' => 'A'])->status);
        self::assertSame(403, $this->post("/news/delete/{$this->newsId}")->status);
        self::assertSame(403, $this->post("/comments/{$commentId}/delete")->status);

        self::assertSame(200, $this->get("/news/view/{$this->newsId}")->status);
        self::assertNotNull(new CommentRepository($this->db)->find($commentId));
        self::assertStringNotContainsString('/news/delete/', $this->get('/')->body);
    }

    public function testDeletingRequiresPostEvenForTheAdmin(): void
    {
        $this->logIn();

        self::assertSame(200, $this->get("/news/delete/{$this->newsId}")->status, 'GET only shows the confirmation');
        self::assertSame(200, $this->get("/news/view/{$this->newsId}")->status);
    }

    public function testTheAdminCanCreateNewsAndDeleteCommentsAndNews(): void
    {
        self::assertSame(401, $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])->status);
        $this->logIn();

        $created = $this->post('/news/create/new', ['title' => 'New', 'short_content' => 'S', 'content' => 'C', 'author_name' => 'A']);
        self::assertSame(303, $created->status);
        self::assertStringContainsString('New', $this->get($created->headers['Location'])->body);

        $commentId = new CommentRepository($this->db)->add($this->newsId, new CommentForm('Lena', 'lena@example.com', '', 'Hi'));
        self::assertStringContainsString("/comments/{$commentId}/delete", $this->get("/news/view/{$this->newsId}")->body);
        self::assertSame(303, $this->post("/comments/{$commentId}/delete")->status);
        self::assertNull(new CommentRepository($this->db)->find($commentId));

        self::assertSame(303, $this->post("/news/delete/{$this->newsId}")->status);
        self::assertSame(404, $this->get("/news/view/{$this->newsId}")->status);

        self::assertSame(303, $this->post('/logout')->status);
        self::assertSame(303, $this->get('/news/create/new')->status);
    }

    private function logIn(): void
    {
        self::assertSame(303, $this->post('/login', ['username' => 'admin', 'password' => 'secret'])->status);
    }

    private function get(string $path): Response
    {
        return $this->kernel->handle(new Request('GET', $path));
    }

    /**
     * @param array<string, string> $form
     * @param string|null $csrf null sends the session's valid token
     */
    private function post(string $path, array $form = [], ?string $csrf = null): Response
    {
        $form[CsrfToken::FIELD] = $csrf ?? new CsrfToken($this->session)->value();

        return $this->kernel->handle(new Request('POST', $path, $form));
    }
}
