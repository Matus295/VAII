<?php

/** @var \App\Models\Equipment[] $newest */
/** @var \App\Models\Category[] $categories category id => Category */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
<section class="hero">
    <h1>Požičovňa športového vybavenia</h1>
    <p>Vyberte si bicykel, lyže, kajak alebo stan, zvoľte termín a vybavenie si vyzdvihnite v Žiline.
        Prehľad dostupnosti a ceny nájdete priamo pri každom vybavení.</p>
    <div class="hero-actions">
        <a class="btn btn-primary" href="<?= $link->url('equipment.index') ?>">Prezrieť katalóg</a>
        <?php if ($isAdmin) { ?>
            <a class="btn" href="<?= $link->url('equipment.add') ?>">Pridať vybavenie</a>
        <?php } ?>
    </div>
</section>

<section>
    <div class="page-header">
        <h2>Najnovšie vybavenie</h2>
        <a href="<?= $link->url('equipment.index') ?>">Zobraziť celý katalóg</a>
    </div>

    <?php if (empty($newest)) { ?>
        <p class="note">Zatiaľ nie je pridané žiadne dostupné vybavenie.
            <?php if ($isAdmin) { ?>
                <a href="<?= $link->url('equipment.add') ?>">Pridať prvé vybavenie</a>
            <?php } ?>
        </p>
    <?php } else { ?>
        <div class="card-grid">
            <?php foreach ($newest as $item) { ?>
                <article class="card item-card">
                    <figure class="photo"><figcaption><?= e($item->getName()) ?></figcaption></figure>
                    <p class="note"><?= e($categories[$item->getCategoryId()]->getName()) ?></p>
                    <h3><?= e($item->getName()) ?></h3>
                    <p class="price-small"><?= e($item->getFormattedPrice()) ?>&nbsp;&euro; / deň</p>
                    <a class="btn" href="<?= $link->url('equipment.detail', ['id' => $item->getId()]) ?>">Zobraziť detail</a>
                </article>
            <?php } ?>
        </div>
    <?php } ?>
</section>

<section>
    <h2>Ako to funguje</h2>
    <ol class="steps">
        <li class="card">
            <strong>1. Vyberte vybavenie</strong>
            <span class="note">Prezrite si katalóg a zvoľte, čo potrebujete.</span>
        </li>
        <li class="card">
            <strong>2. Zvoľte termín</strong>
            <span class="note">V kalendári vidíte, kedy je vybavenie voľné.</span>
        </li>
        <li class="card">
            <strong>3. Vyzdvihnite a športujte</strong>
            <span class="note">Po schválení rezervácie si vybavenie prevezmete v Žiline.</span>
        </li>
    </ol>
</section>