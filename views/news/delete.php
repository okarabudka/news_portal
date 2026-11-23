<?php
/**
 * @var Okarabudka\NewsPortal\News\News $newsItem
 * @var Okarabudka\NewsPortal\Security\CsrfToken $csrf
 */
?>
        <div id="comments">
            <h2>Delete news</h2>
            <p>Do you really want to delete &ldquo;<?= e($newsItem->title) ?>&rdquo; and its comments?</p>

            <form action="/news/delete/<?= $newsItem->id ?>" method="post">
                <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                <input type="submit" value="Delete">
                <a href="/news/view/<?= $newsItem->id ?>">Cancel</a>
            </form>
        </div>
