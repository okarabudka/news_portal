<?php
/**
 * @var Okarabudka\NewsPortal\News\News $newsItem
 * @var list<Okarabudka\NewsPortal\Comment\Comment> $comments
 */
?>
        <article>
            <h1><?= e($newsItem->title) ?></h1>
            <p>By <?= e($newsItem->authorName) ?>,
                <time datetime="<?= $newsItem->publishedAt->format('c') ?>"><?= $newsItem->publishedAt->format('j M Y, H:i') ?></time></p>
            <p><?= nl2br(e($newsItem->content)) ?></p>
        </article>

        <div id="comments">
            <h2>Comments</h2>
            <ul>
<?php foreach ($comments as $comment): ?>
                <li>
                    <article>
                        <header>
                            <address>By <?= e($comment->author) ?></address>
                            <time datetime="<?= $comment->postedAt->format('c') ?>"><?= $comment->postedAt->format('j M Y, H:i') ?></time>
                        </header>
                        <div class="comcont">
                            <p><?= nl2br(e($comment->text)) ?></p>
                        </div>
                    </article>
                </li>
<?php endforeach; ?>
<?php if ($comments === []): ?>
                <li><p>No comments yet. Be the first!</p></li>
<?php endif; ?>
            </ul>

            <h2>Write a comment</h2>
            <form action="/news/view/<?= $newsItem->id ?>" method="post">
                <div class="one_third first">
                    <label for="name">Name <span>*</span></label>
                    <input type="text" name="name" id="name" value="" size="22">
                </div>
                <div class="one_third">
                    <label for="email">Email <span>*</span></label>
                    <input type="text" name="email" id="email" value="" size="22">
                </div>
                <div class="one_third">
                    <label for="url">Website</label>
                    <input type="text" name="url" id="url" value="" size="22">
                </div>
                <div class="block clear">
                    <label for="comment">Your comment</label>
                    <textarea name="comment" id="comment" cols="25" rows="10"></textarea>
                </div>
                <div>
                    <input type="submit" value="Post comment">
                </div>
            </form>
        </div>
