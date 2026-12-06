<?php

/** @var string $email */
/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-header">
    <h1>Prihlásenie</h1>
</div>

<section class="card form-card">
    <?php if (!empty($message)) { ?>
        <div class="form-errors" role="alert"><?= e($message) ?></div>
    <?php } ?>
    <form method="post" action="<?= $link->url('auth.login') ?>">
        <label for="email">E-mail
            <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="150" required autofocus>
        </label>
        <label for="password">Heslo
            <input type="password" id="password" name="password" required>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
        </div>
    </form>
    <p class="note">Nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a>.</p>
</section>