<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal;

use Closure;
use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\Controller\AuthController;
use Okarabudka\NewsPortal\Controller\NewsController;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\Http\Router;
use Okarabudka\NewsPortal\News\NewsRepository;
use Okarabudka\NewsPortal\Security\AdminAuth;
use Okarabudka\NewsPortal\Security\CsrfToken;
use Okarabudka\NewsPortal\Session\Session;
use Okarabudka\NewsPortal\View\View;
use PDO;
use Throwable;

/**
 * Composition root: creates the services, declares the routes and turns a Request into a Response.
 */
final readonly class Kernel
{
    private Router $router;
    private View $view;
    private CsrfToken $csrf;

    public function __construct(PDO $db, Session $session, AdminAuth $auth)
    {
        $this->csrf = new CsrfToken($session);
        $this->view = new View(dirname(__DIR__) . '/views', ['csrf' => $this->csrf, 'auth' => $auth]);
        $news = new NewsController(new NewsRepository($db), new CommentRepository($db), $this->view);
        $login = new AuthController($auth, $this->view);

        $router = new Router();
        $router->get('/', static fn(): Response => $news->index());
        $router->get('/news/index', static fn(): Response => $news->index());
        $router->get('/news/view/{id}', static fn(Request $r, array $p): Response => $news->show((int) $p['id']));
        $router->post('/news/view/{id}', static fn(Request $r, array $p): Response => $news->addComment($r, (int) $p['id']));

        $router->get('/login', static fn(): Response => $login->loginForm());
        $router->post('/login', static fn(Request $r): Response => $login->login($r));
        $router->post('/logout', static fn(): Response => $login->logout());

        $router->get('/news/create/new', $this->adminOnly($auth, static fn(): Response => $news->createForm()));
        $router->post('/news/create/new', $this->adminOnly($auth, static fn(Request $r): Response => $news->create($r)));
        $router->get('/news/delete/{id}', $this->adminOnly($auth, static fn(Request $r, array $p): Response => $news->deleteForm((int) $p['id'])));
        $router->post('/news/delete/{id}', $this->adminOnly($auth, static fn(Request $r, array $p): Response => $news->delete((int) $p['id'])));
        $router->post('/comments/{id}/delete', $this->adminOnly($auth, static fn(Request $r, array $p): Response => $news->deleteComment((int) $p['id'])));
        $this->router = $router;
    }

    public function handle(Request $request): Response
    {
        try {
            // Checked here for every POST, so no single action can forget it.
            if ($request->method === 'POST' && !$this->csrf->isValid($request->post(CsrfToken::FIELD))) {
                return new Response($this->view->render('error', [
                    'message' => 'The form has expired. Please go back, reload the page and try again.',
                ], 'Forbidden'), 403);
            }

            return $this->router->dispatch($request)
                ?? new Response($this->view->render('error', ['message' => 'Page not found.'], 'Not found'), 404);
        } catch (Throwable $e) {
            // Details go to the log, never to the visitor.
            error_log((string) $e);

            return new Response('Something went wrong. Please try again later.', 500, ['Content-Type' => 'text/plain; charset=UTF-8']);
        }
    }

    /**
     * Guests are sent to the login page; a POST without login is refused, so nothing changes.
     *
     * @param Closure(Request, array<string, string>): Response $handler
     *
     * @return Closure(Request, array<string, string>): Response
     */
    private function adminOnly(AdminAuth $auth, Closure $handler): Closure
    {
        $view = $this->view;

        return static function (Request $request, array $params) use ($auth, $handler, $view): Response {
            /** @var array<string, string> $params the Router passes named placeholder values */
            if ($auth->isAdmin()) {
                return $handler($request, $params);
            }

            return $request->method === 'GET'
                ? Response::redirect('/login')
                : new Response($view->render('error', ['message' => 'Only the administrator can do this.'], 'Forbidden'), 403);
        };
    }
}
