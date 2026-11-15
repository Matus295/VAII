<?php

/** @var \App\Models\Category $category */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */

$isNew = $category->getId() === null;
?>
<nav class="breadcrumb" aria-label="Omrvinková navigácia">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('category.index') ?>">Kategórie</a></li>
        <li><?= $isNew ? 'Pridať kategóriu' : 'Upraviť kategóriu' ?></li>
    </ol>
</nav>

<div class="card form-card">
    <h1><?= $isNew ? 'Pridať kategóriu' : 'Upraviť kategóriu' ?></h1>

    <?php if (!empty($errors)) { ?>
        <div class="form-errors" role="alert">
            <strong>Formulár obsahuje chyby:</strong>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?= e($error) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form action="<?= $link->url('category.save') ?>" method="post">
        <input type="hidden" name="id" value="<?= $category->getId() ?>">

        <label>Názov
            <input type="text" name="name" maxlength="50" value="<?= e($category->getName()) ?>" required>
        </label>

        <label>Popis (nepovinné)
            <textarea name="description" rows="4" maxlength="1000"><?= e($category->getDescription()) ?></textarea>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Uložiť</button>
            <a class="btn" href="<?= $link->url('category.index') ?>">Zrušiť</a>
        </div>
    </form>
</div>