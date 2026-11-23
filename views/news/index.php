<?php
/** @var list<Okarabudka\NewsPortal\News\News> $news */
?>
        <div id="comments">
            <ul>
<?php foreach ($news as $newsItem): ?>
                <li>
                    <article>
                        <header>
                            <address>
                                <h1><a href="/news/view/<?= $newsItem->id ?>"><?= e($newsItem->title) ?></a></h1>
                                By <?= e($newsItem->authorName) ?>
                            </address>
                            <time datetime="<?= $newsItem->publishedAt->format('c') ?>"><?= $newsItem->publishedAt->format('j M Y, H:i') ?></time>
                        </header>
                        <div class="comcont">
                            <p><?= e($newsItem->summary) ?></p>
                        </div>
                        <p class="nospace"><a href="/news/view/<?= $newsItem->id ?>">Read more &raquo;</a></p>
                        <p class="nospace"><a href="/news/delete/<?= $newsItem->id ?>">Delete</a></p>
                    </article>
                </li>
<?php endforeach; ?>
            </ul>
        </div>
