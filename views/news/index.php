<?php include ROOT . '/views/layouts/header.php'; ?>

<div class="wrapper row3">
    <main id="container" class="clear">
        <!-- container body -->
        <!-- ########################################################################################## -->
        <?php foreach($news as $newsItem): ?>

            <div id="comments">
            <ul>
                <li>
                    <article>
                        <header>
                            <address>
                                <h1><a href="/news/view/<?= e($newsItem->id) ?>"><?= e($newsItem->title) ?></a></h1>
                                By <a href="#"><?= e($newsItem->authorName) ?></a>
                            </address>
                            <time datetime="<?= $newsItem->publishedAt->format('c') ?>"><?= $newsItem->publishedAt->format('j M Y, H:i') ?></time>
                        </header>
                        <div class="comcont">
                            <p><?= e($newsItem->summary) ?></p>
                        </div>
                        <p class="nospace"><a href="/news/view/<?= e($newsItem->id) ?>">Read more &raquo;</a></p>
                        <p class="nospace"><a href="/news/delete/<?= e($newsItem->id) ?>">Delete</a></p>
                    </article>
                </li>
            </ul>
            </div>

        <?php endforeach; ?>
        <!-- ########################################################################################## -->
        <!-- / container body -->
        <div class="clear"></div>
    </main>
</div>

<?php include ROOT . '/views/layouts/footer.php'; ?>
