<?php
/**
 * @var Okarabudka\NewsPortal\News\News $newsItem
 * @var list<Okarabudka\NewsPortal\Comment\Comment> $comments
 * @var Okarabudka\NewsPortal\Comment\CommentForm $form
 * @var array<string, string> $errors
 * @var Okarabudka\NewsPortal\Security\CsrfToken $csrf
 * @var Okarabudka\NewsPortal\Security\AdminAuth $auth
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
<?php if ($auth->isAdmin()): ?>
                        <form action="/comments/<?= $comment->id ?>/delete" method="post">
                            <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                            <button type="submit" class="link-button">Delete comment</button>
                        </form>
<?php endif; ?>
                    </article>
                </li>
<?php endforeach; ?>
<?php if ($comments === []): ?>
                <li><p>No comments yet. Be the first!</p></li>
<?php endif; ?>
            </ul>

            <h2 id="write-comment">Write a comment</h2>
<?php if ($errors !== []): ?>
            <p class="form-error">Please correct the marked fields.</p>
<?php endif; ?>
            <form action="/news/view/<?= $newsItem->id ?>#write-comment" method="post">
                <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                <div class="one_third first">
                    <label for="name">Name <span>*</span></label>
                    <input type="text" name="name" id="name" value="<?= e($form->name) ?>" size="22" maxlength="100" required>
<?php if (isset($errors['name'])): ?>
                    <p class="form-error"><?= e($errors['name']) ?></p>
<?php endif; ?>
                </div>
                <div class="one_third">
                    <label for="email">Email <span>*</span></label>
                    <input type="email" name="email" id="email" value="<?= e($form->email) ?>" size="22" maxlength="255" required>
<?php if (isset($errors['email'])): ?>
                    <p class="form-error"><?= e($errors['email']) ?></p>
<?php endif; ?>
                </div>
                <div class="one_third">
                    <label for="url">Website</label>
                    <input type="url" name="url" id="url" value="<?= e($form->website) ?>" size="22" maxlength="255">
<?php if (isset($errors['url'])): ?>
                    <p class="form-error"><?= e($errors['url']) ?></p>
<?php endif; ?>
                </div>
                <div class="block clear">
                    <label for="comment">Your comment <span>*</span></label>
                    <textarea name="comment" id="comment" cols="25" rows="10" maxlength="2000" required><?= e($form->text) ?></textarea>
<?php if (isset($errors['comment'])): ?>
                    <p class="form-error"><?= e($errors['comment']) ?></p>
<?php endif; ?>
                </div>
                <div>
                    <input type="submit" value="Post comment">
                </div>
            </form>
        </div>
