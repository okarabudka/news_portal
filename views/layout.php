<?php
/**
 * @var string $title
 * @var string $content already escaped HTML of the page
 * @var Okarabudka\NewsPortal\Security\AdminAuth $auth
 * @var Okarabudka\NewsPortal\Security\CsrfToken $csrf
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= e($title) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/styles/layout.css" rel="stylesheet" type="text/css" media="all">
</head>
<body id="top" class="bgded fixed" style="background-image:url('/images/background/1.png');">
<div class="wrapper row0">
    <header id="header" class="clear">
        <div id="logo">
            <h1><a href="/">News Portal</a></h1>
            <p>Local news and comments.</p>
        </div>
    </header>
</div>
<div class="wrapper row1">
    <nav id="mainav" class="clear">
        <ul class="clear">
            <li class="active"><a href="/">Home</a></li>
<?php if ($auth->isAdmin()): ?>
            <li><a href="/news/create/new">Add news</a></li>
            <li>
                <form action="/logout" method="post" class="inline-form">
                    <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                    <button type="submit" class="link-button">Log out</button>
                </form>
            </li>
<?php else: ?>
            <li><a href="/login">Admin login</a></li>
<?php endif; ?>
        </ul>
    </nav>
</div>
<div class="wrapper row3">
    <main id="container" class="clear">
<?= $content ?>
        <div class="clear"></div>
    </main>
</div>
<div class="wrapper row4">
    <footer id="footer" class="clear">
        <h6 class="title">About</h6>
        <p class="nospace">A small news portal written in plain PHP in 2017 and refactored step by step as a case study.</p>
    </footer>
</div>
<div id="copyright" class="clear">
    <p class="fl_left">&copy; 2017&ndash;2026 <a target="_blank" href="https://github.com/okarabudka/news_portal">github.com/okarabudka/news_portal</a></p>
    <p class="fl_right">Template <a target="_blank" href="https://www.os-templates.com/">Illusion by OS Templates</a></p>
</div>
</body>
</html>
