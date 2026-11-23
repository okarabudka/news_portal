<?php
/**
 * @var string $username
 * @var string|null $error
 * @var Okarabudka\NewsPortal\Security\CsrfToken $csrf
 */
?>
        <div id="comments">
            <h2>Log in as administrator</h2>
<?php if ($error !== null): ?>
            <p class="form-error"><?= e($error) ?></p>
<?php endif; ?>

            <form action="/login" method="post">
                <input type="hidden" name="<?= Okarabudka\NewsPortal\Security\CsrfToken::FIELD ?>" value="<?= e($csrf->value()) ?>">
                <div class="one_third first">
                    <label for="username">Username <span>*</span></label>
                    <input type="text" name="username" id="username" value="<?= e($username) ?>" size="22" autocomplete="username" required>
                </div>
                <div class="one_third">
                    <label for="password">Password <span>*</span></label>
                    <input type="password" name="password" id="password" value="" size="22" autocomplete="current-password" required>
                </div>
                <div class="block clear">
                    <input type="submit" value="Log in">
                </div>
            </form>
        </div>
