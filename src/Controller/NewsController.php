<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\News\News;
use Okarabudka\NewsPortal\News\NewsRepository;
use Okarabudka\NewsPortal\View\View;

final readonly class NewsController
{
    private const int NEWS_PER_PAGE = 10;

    public function __construct(
        private NewsRepository $news,
        private CommentRepository $comments,
        private View $view,
    ) {}

    public function index(): Response
    {
        return new Response($this->view->render('news/index', [
            'news' => $this->news->latest(self::NEWS_PER_PAGE),
        ]));
    }

    public function show(int $id): Response
    {
        $newsItem = $this->news->find($id);
        if ($newsItem === null) {
            return $this->notFound();
        }

        return $this->renderArticle($newsItem);
    }

    public function addComment(Request $request, int $id): Response
    {
        $newsItem = $this->news->find($id);
        if ($newsItem === null) {
            return $this->notFound();
        }

        $fields = [
            'author' => $request->post('name'),
            'author_mail' => $request->post('email'),
            'author_website' => $request->post('url'),
            'comment_text' => $request->post('comment'),
        ];

        $errors = [];
        if ($fields['author'] === '') {
            $errors[] = 'Enter your name.';
        }
        if ($fields['author_mail'] === '') {
            $errors[] = 'Enter your email.';
        }

        if ($errors !== []) {
            return $this->renderArticle($newsItem, 422);
        }

        $this->comments->add($id, $fields);

        return Response::redirect("/news/view/$id#comments");
    }

    public function createForm(): Response
    {
        return new Response($this->view->render('news/create', ['errors' => []], 'Add news'));
    }

    public function create(Request $request): Response
    {
        $fields = [
            'title' => $request->post('title'),
            'short_content' => $request->post('short_content'),
            'content' => $request->post('content'),
            'author_name' => $request->post('author_name'),
        ];

        $errors = [];
        if ($fields['title'] === '') {
            $errors[] = 'Enter a title.';
        }
        if ($fields['short_content'] === '') {
            $errors[] = 'Enter a summary.';
        }
        if ($fields['content'] === '') {
            $errors[] = 'Enter the text.';
        }
        if ($fields['author_name'] === '') {
            $errors[] = 'Enter the author name.';
        }

        if ($errors !== []) {
            return new Response($this->view->render('news/create', ['errors' => $errors], 'Add news'), 422);
        }

        $id = $this->news->add($fields);

        return Response::redirect("/news/view/$id");
    }

    public function deleteForm(int $id): Response
    {
        $newsItem = $this->news->find($id);
        if ($newsItem === null) {
            return $this->notFound();
        }

        return new Response($this->view->render('news/delete', ['newsItem' => $newsItem], 'Delete news'));
    }

    public function delete(int $id): Response
    {
        $this->news->delete($id);

        return Response::redirect('/');
    }

    private function renderArticle(News $newsItem, int $status = 200): Response
    {
        return new Response($this->view->render('news/show', [
            'newsItem' => $newsItem,
            'comments' => $this->comments->forNews($newsItem->id),
        ], $newsItem->title), $status);
    }

    private function notFound(): Response
    {
        return new Response($this->view->render('error', ['message' => 'This news item does not exist.'], 'Not found'), 404);
    }
}
