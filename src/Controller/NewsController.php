<?php

/**
 * Created by PhpStorm.
 * User: User
 * Date: 10.02.2017
 * Time: 18:05
 */

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Model\Comments;
use Okarabudka\NewsPortal\Model\News;

class NewsController
{

    public function actionIndex()
    {
        $news = array();
        $news = News::getAllNews();

        require_once ROOT . '/views/news/index.php';

        return true;
    }

    public function actionView($id)
    {
        if($id){

            $newsItem = News::getNewsItemByID($id);

            $commentsList = Comments::getCommentsList($id);

            if (isset($_POST['submit'])) {
                // Если форма отправлена
                // Получаем данные из формы
                $options['author'] = $_POST['name'];
                $options['author_mail'] = $_POST['email'];
                $options['author_website'] = $_POST['url'];
                $options['comment_text'] = $_POST['comment'];

                // Флаг ошибок в форме
                $errors = array();

                // При необходимости можно валидировать значения нужным образом
                if (!isset($options['author']) || empty($options['author'])) {
                    $errors[] = 'Enter your name.';
                }

                if (!isset($options['author_mail']) || empty($options['author_mail'])) {
                    $errors[] = 'Enter your email.';
                }

                if ($errors == false) {
                    Comments::createComment($options, $id);

                    // Post/Redirect/Get: back to the article, so a reload does not post the comment twice.
                    header("Location: /news/view/$id#comments", true, 303);
                    exit;
                }
            }

            require_once ROOT . '/views/news/view.php';

        }

        return true;
    }

    public function actionCreate()
    {

        // Обработка формы
        if (isset($_POST['submit'])) {
            // Если форма отправлена
            // Получаем данные из формы
            $options['title'] = $_POST['title'];
            $options['short_content'] = $_POST['short_content'];
            $options['content'] = $_POST['content'];
            $options['author_name'] = $_POST['author_name'];


            // Флаг ошибок в форме
            $errors = array();

            // При необходимости можно валидировать значения нужным образом
            if (!isset($options['title']) || empty($options['title'])) {
                $errors[] = 'Enter a title.';
            }

            if (!isset($options['short_content']) || empty($options['short_content'])) {
                $errors[] = 'Enter a summary.';
            }

            if (!isset($options['content']) || empty($options['content'])) {
                $errors[] = 'Enter the text.';
            }

            if (!isset($options['author_name']) || empty($options['author_name'])) {
                $errors[] = 'Enter the author name.';
            }

            if ($errors == false) {
                $id = News::createNews($options);

                header("Location: /news/view/$id", true, 303);
                exit;
            }
        }

        // Подключаем вид
        require_once(ROOT . '/views/news/create.php');
        return true;
    }

    public function actionDelete($id)
    {

        // Обработка формы
        if (isset($_POST['submit'])) {
            // Если форма отправлена
            // Удаляем товар
            News::deleteNewsById($id);

            header("Location: /", true, 303);
            exit;
        }

        // Подключаем вид
        require_once(ROOT . '/views/news/delete.php');
        return true;
    }

}