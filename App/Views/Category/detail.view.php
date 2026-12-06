<?php

/** @var \App\Models\Category $category */
/** @var \App\Models\Equipment[] $items */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
    <nav class="breadcrumb" aria-label="Omrvinková navigácia">
        <ol>
            <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
            <li><a href="<?= $link->url('category.index') ?>">Kategórie</a></li>
            <li><?= e($category->getName()) ?></li>
        </ol>
    </nav>

    <div class="page-header">
        <h1><?= e($category->getName()) ?></h1>
        <?php if ($isAdmin) { ?>
            <div class="actions">
                <a class="btn" href="<?= $link->url('category.edit', ['id' => $category->getId()]) ?>">Upraviť kategóriu</a>
                <a class="btn btn-primary" href="<?= $link->url('equipment.add', ['categoryId' => $category->getId()]) ?>">Pridať vybavenie do kategórie</a>
            </div>
        <?php } ?>
    </div>

<?php if ($category->getDescription() !== null && $category->getDescription() !== '') { ?>
    <p><?= nl2br(e($category->getDescription())) ?></p>
<?php } ?>

    <h2>Vybavenie v kategórii</h2>
<?php if (empty($items)) { ?>
    <p class="note">V tejto kategórii zatiaľ nie je žiadne vybavenie.</p>
<?php } else { ?>
    <table class="items-table">
        <caption class="note">Počet kusov: <?= count($items) ?></caption>
        <thead>
        <tr>
            <th>Názov</th>
            <th>Cena za deň</th>
            <th>Stav</th>
            <th>Akcie</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td data-label="Názov"><strong><?= e($item->getName()) ?></strong></td>
                <td data-label="Cena za deň"><?= e($item->getFormattedPrice()) ?>&nbsp;&euro;</td>
                <td data-label="Stav">
                    <span class="badge <?= $item->getStatus() === 'available' ? '' : 'badge-off' ?>"><?= e($item->getStatusLabel()) ?></span>
                </td>
                <td data-label="Akcie">
                    <div class="actions">
                        <a class="btn btn-sm" href="<?= $link->url('equipment.detail', ['id' => $item->getId()]) ?>">Detail</a>
                        <?php if ($isAdmin) { ?>
                            <a class="btn btn-sm" href="<?= $link->url('equipment.edit', ['id' => $item->getId()]) ?>">Zmeniť kategóriu</a>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>