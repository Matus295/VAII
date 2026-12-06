<?php

/** @var string $name */
/** @var string $email */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-header">
    <h1>Registrácia</h1>
</div>

<section class="card form-card">
    <?php if (!empty($errors)) { ?>
        <ul class="form-errors" role="alert">
            <?php foreach ($errors as $error) { ?>
                <li><?= e($error) ?></li>
            <?php } ?>
        </ul>
    <?php } ?>
    <form method="post" action="<?= $link->url('auth.register') ?>">
        <label for="name">Meno
            <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required autofocus>
        </label>
        <label for="email">E-mail
            <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="150" required>
        </label>
        <label for="password">Heslo (najmenej 8 znakov)
            <input type="password" id="password" name="password" minlength="8" maxlength="72" required>
        </label>
        <label for="passwordAgain">Heslo znova
            <input type="password" id="passwordAgain" name="passwordAgain" minlength="8" maxlength="72" required>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
        </div>
    </form>
    <p class="note">Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa</a>.</p>
</section>