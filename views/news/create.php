<?php
/**
 * @var Okarabudka\NewsPortal\News\NewsForm $form
 * @var array<string, string> $errors
 * @var Okarabudka\NewsPortal\Security\CsrfToken $csrf
 */
?>
        <div id="comments">
            <h2>Add news</h2>
<?php if ($errors !== []): ?>
            <p class="form-error">Please correct the marked fields.</p>
<?php endif; ?>

            <form action="/news/create/new" method="post">
                <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                <div class="one_third first">
                    <label for="author_name">Author <span>*</span></label>
                    <input type="text" name="author_name" id="author_name" value="<?= e($form->authorName) ?>" size="22" maxlength="100" required>
<?php if (isset($errors['author_name'])): ?>
                    <p class="form-error"><?= e($errors['author_name']) ?></p>
<?php endif; ?>
                </div>
                <div class="one_third">
                    <label for="title">Title <span>*</span></label>
                    <input type="text" name="title" id="title" value="<?= e($form->title) ?>" size="22" maxlength="255" required>
<?php if (isset($errors['title'])): ?>
                    <p class="form-error"><?= e($errors['title']) ?></p>
<?php endif; ?>
                </div>
                <div class="one_third">
                    <label for="short_content">Summary <span>*</span></label>
                    <input type="text" name="short_content" id="short_content" value="<?= e($form->summary) ?>" size="22" maxlength="500" required>
<?php if (isset($errors['short_content'])): ?>
                    <p class="form-error"><?= e($errors['short_content']) ?></p>
<?php endif; ?>
                </div>
                <div class="block clear">
                    <label for="content">Text <span>*</span></label>
                    <textarea name="content" id="content" cols="25" rows="10" required><?= e($form->content) ?></textarea>
<?php if (isset($errors['content'])): ?>
                    <p class="form-error"><?= e($errors['content']) ?></p>
<?php endif; ?>
                </div>
                <div>
                    <input type="submit" value="Publish">
                </div>
            </form>
        </div>
