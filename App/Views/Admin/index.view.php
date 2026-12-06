<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<div class="page-header">
    <h1>Administrácia</h1>
</div>

<p>Vitajte, <strong><?= e($user->getName()) ?></strong>. Táto časť aplikácie je prístupná iba správcovi.</p>

<div class="card-grid">
    <article class="card">
        <h2>Vybavenie</h2>
        <p class="note">Pridávanie, úprava a mazanie vybavenia.</p>
        <a class="btn" href="<?= $link->url('equipment.index') ?>">Spravovať vybavenie</a>
    </article>
    <article class="card">
        <h2>Kategórie</h2>
        <p class="note">Pridávanie, úprava a mazanie kategórií.</p>
        <a class="btn" href="<?= $link->url('category.index') ?>">Spravovať kategórie</a>
    </article>
</div>