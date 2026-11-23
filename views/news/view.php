<?php include ROOT . '/views/layouts/header.php'; ?>

<div class="wrapper row3">
    <main id="container" class="clear">
        <!-- container body -->
        <!-- ########################################################################################## -->

        <h1><?= e($newsItem->title) ?></h1>
        <p><?= e($newsItem->authorName) ?></p>
        <time datetime="<?= $newsItem->publishedAt->format('c') ?>"><?= $newsItem->publishedAt->format('j M Y, H:i') ?></time>
        <p><?= nl2br(e($newsItem->content)) ?></p>

        <div id="comments" >
            <h2>Comments</h2>
            <ul>

<?php if ($commentsList !== []): ?>

                <?php foreach($commentsList as $comment): ?>
                <li>
                    <article>
                        <header>
                            <address>
                                By <span><?= e($comment->author) ?></span>
                            </address>
                            <time datetime="<?= $comment->postedAt->format('c') ?>"><?= $comment->postedAt->format('j M Y, H:i') ?></time>
                        </header>
                        <div class="comcont">
                            <p><?= nl2br(e($comment->text)) ?></p>
                        </div>
                    </article>
                </li>
                <?php endforeach; ?>

<?php else: ?>

                <li>
                    <article>
                        <header>
                            <address>
                                <h2>No comments yet. Be the first!</h2>
                            </address>
                        </header>
                    </article>
                </li>

<?php endif; ?>

            </ul>
            <h2>Write a comment</h2>
            <form action="#" method="post">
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
                    <label for="comment">Your Comment</label>
                    <textarea name="comment" id="comment" cols="25" rows="10"></textarea>
                </div>
                <div>
                    <input name="submit" type="submit" value="Post comment">
                    &nbsp;
<!--                    <input name="reset" type="reset" value="Reset Form">-->
                </div>
            </form>
        </div>
        <!-- ########################################################################################## -->
        <!-- / container body -->
        <div class="clear"></div>
    </main>
</div>

<?php include ROOT . '/views/layouts/footer.php'; ?>