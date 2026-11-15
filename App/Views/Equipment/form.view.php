<?php

/** @var \App\Models\Equipment $item */
/** @var string[] $errors */
/** @var \App\Models\Category[] $categories category id => Category */
/** @var \Framework\Support\LinkGenerator $link */

$isNew = $item->getId() === null;
?>
<nav class="breadcrumb" aria-label="Omrvinková navigácia">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('equipment.index') ?>">Katalóg vybavenia</a></li>
        <li><?= $isNew ? 'Pridať vybavenie' : 'Upraviť vybavenie' ?></li>
    </ol>
</nav>

<div class="card form-card">
    <h1><?= $isNew ? 'Pridať vybavenie' : 'Upraviť vybavenie' ?></h1>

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

    <form action="<?= $link->url('equipment.save') ?>" method="post">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">

        <label>Názov
            <input type="text" name="name" maxlength="100" value="<?= e($item->getName()) ?>" required>
        </label>

        <label>Kategória
            <select name="categoryId" required>
                <option value="">– vyberte –</option>
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category->getId() ?>" <?= $item->getCategoryId() === $category->getId() ? 'selected' : '' ?>><?= e($category->getName()) ?></option>
                <?php } ?>
            </select>
            <span class="note">Chýba kategória? <a href="<?= $link->url('category.add') ?>">Pridať kategóriu</a></span>
        </label>

        <label>Popis (nepovinné)
            <textarea name="description" rows="4" maxlength="2000"><?= e($item->getDescription()) ?></textarea>
        </label>

        <div class="form-row">
            <label>Cena za deň (&euro;)
                <input type="number" name="pricePerDay" min="0" step="0.01" value="<?= e($item->getPricePerDay()) ?>" required>
            </label>
            <label>Stav
                <select name="status" required>
                    <?php foreach (\App\Models\Equipment::STATUSES as $value => $label) { ?>
                        <option value="<?= e($value) ?>" <?= $item->getStatus() === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php } ?>
                </select>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Uložiť</button>
            <a class="btn" href="<?= $link->url('equipment.index') ?>">Zrušiť</a>
        </div>
    </form>
</div>