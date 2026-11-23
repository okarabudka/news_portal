<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Model\Comments;
use Okarabudka\NewsPortal\Model\News;

class NewsController
{
    public function actionIndex(): void
    {
        $news = News::getAllNews();

        require ROOT . '/views/news/index.php';
    }

    public function actionView(int $id): void
    {
        $newsItem = News::getNewsItemByID($id);
        if ($newsItem === null) {
            $this->notFound();

            return;
        }

        $commentsList = Comments::getCommentsList($id);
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
                Comments::createComment($options, $id);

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
                $id = News::createNews($options);

                header("Location: /news/view/$id", true, 303);
                exit;
            }
        }

        require ROOT . '/views/news/create.php';
    }

    public function actionDelete(int $id): void
    {
        if (isset($_POST['submit'])) {
            News::deleteNewsById($id);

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
