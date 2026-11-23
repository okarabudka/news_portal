<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Comment\CommentForm;
use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\News\News;
use Okarabudka\NewsPortal\News\NewsForm;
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

        return $this->renderArticle($newsItem, new CommentForm(), []);
    }

    public function addComment(Request $request, int $id): Response
    {
        $newsItem = $this->news->find($id);
        if ($newsItem === null) {
            return $this->notFound();
        }

        $form = CommentForm::fromRequest($request);
        $errors = $form->validate();
        if ($errors !== []) {
            return $this->renderArticle($newsItem, $form, $errors, 422);
        }

        $this->comments->add($id, $form);

        return Response::redirect("/news/view/$id#comments");
    }

    public function deleteComment(int $commentId): Response
    {
        $comment = $this->comments->find($commentId);
        if ($comment === null) {
            return $this->notFound();
        }

        $this->comments->delete($commentId);

        return Response::redirect("/news/view/{$comment->newsId}#comments");
    }

    public function createForm(): Response
    {
        return $this->renderCreateForm(new NewsForm(), []);
    }

    public function create(Request $request): Response
    {
        $form = NewsForm::fromRequest($request);
        $errors = $form->validate();
        if ($errors !== []) {
            return $this->renderCreateForm($form, $errors, 422);
        }

        $id = $this->news->add($form);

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

    /**
     * @param array<string, string> $errors
     */
    private function renderArticle(News $newsItem, CommentForm $form, array $errors, int $status = 200): Response
    {
        return new Response($this->view->render('news/show', [
            'newsItem' => $newsItem,
            'comments' => $this->comments->forNews($newsItem->id),
            'form' => $form,
            'errors' => $errors,
        ], $newsItem->title), $status);
    }

    /**
     * @param array<string, string> $errors
     */
    private function renderCreateForm(NewsForm $form, array $errors, int $status = 200): Response
    {
        return new Response($this->view->render('news/create', ['form' => $form, 'errors' => $errors], 'Add news'), $status);
    }

    private function notFound(): Response
    {
        return new Response($this->view->render('error', ['message' => 'This news item does not exist.'], 'Not found'), 404);
    }
}
