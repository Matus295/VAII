<?php

/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-header">
    <h1>Odhlásenie</h1>
</div>

<section class="card form-card">
    <p>Boli ste úspešne odhlásení.</p>
    <div class="form-actions">
        <a class="btn btn-primary" href="<?= $link->url('auth.login') ?>">Prihlásiť sa znova</a>
        <a class="btn" href="<?= $link->url('home.index') ?>">Späť na úvodnú stránku</a>
    </div>
</section>