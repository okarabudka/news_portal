<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Comment\CommentRepository;
use Okarabudka\NewsPortal\News\NewsRepository;

final readonly class NewsController
{
    private const int NEWS_PER_PAGE = 10;

    public function __construct(
        private NewsRepository $news,
        private CommentRepository $comments,
    ) {}

    public function actionIndex(): void
    {
        $news = $this->news->latest(self::NEWS_PER_PAGE);

        require ROOT . '/views/news/index.php';
    }

    public function actionView(int $id): void
    {
        $newsItem = $this->news->find($id);
        if ($newsItem === null) {
            $this->notFound();

            return;
        }

        $commentsList = $this->comments->forNews($id);
        $errors = [];

        if (isset($_POST['submit'])) {
            $options = [
                'author' => $this->postedString('name'),
                'author_mail' => $this->postedString('email'),
                'author_website' => $this->postedString('url'),
                'comment_text' => $this->postedString('comment'),
            ];

            if ($options['author'] === '') {
                $errors[] = 'Enter your name.';
            }

            if ($options['author_mail'] === '') {
                $errors[] = 'Enter your email.';
            }

            if ($errors === []) {
                $this->comments->add($id, $options);

                // Post/Redirect/Get: back to the article, so a reload does not post the comment twice.
                header("Location: /news/view/$id#comments", true, 303);
                exit;
            }
        }

        require ROOT . '/views/news/view.php';
    }

    public function actionCreate(): void
    {
        $errors = [];

        if (isset($_POST['submit'])) {
            $options = [
                'title' => $this->postedString('title'),
                'short_content' => $this->postedString('short_content'),
                'content' => $this->postedString('content'),
                'author_name' => $this->postedString('author_name'),
            ];

            if ($options['title'] === '') {
                $errors[] = 'Enter a title.';
            }

            if ($options['short_content'] === '') {
                $errors[] = 'Enter a summary.';
            }

            if ($options['content'] === '') {
                $errors[] = 'Enter the text.';
            }

            if ($options['author_name'] === '') {
                $errors[] = 'Enter the author name.';
            }

            if ($errors === []) {
                $id = $this->news->add($options);

                header("Location: /news/view/$id", true, 303);
                exit;
            }
        }

        require ROOT . '/views/news/create.php';
    }

    public function actionDelete(int $id): void
    {
        if (isset($_POST['submit'])) {
            $this->news->delete($id);

            header('Location: /', true, 303);
            exit;
        }

        require ROOT . '/views/news/delete.php';
    }

    private function postedString(string $name): string
    {
        $value = $_POST[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo 'News not found';
    }
}
