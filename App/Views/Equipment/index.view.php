<?php

/** @var \App\Models\Equipment[] $items */
/** @var \App\Models\Category[] $categories category id => Category */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <div class="page-header">
        <h1>Katalóg vybavenia</h1>
        <a class="btn btn-primary" href="<?= $link->url('equipment.add') ?>">Pridať vybavenie</a>
    </div>

<?php if (empty($items)) { ?>
    <p class="note">V katalógu zatiaľ nie je žiadne vybavenie.</p>
<?php } else { ?>
    <table class="items-table">
        <caption class="note">Počet záznamov: <?= count($items) ?></caption>
        <thead>
        <tr>
            <th>Názov</th>
            <th>Kategória</th>
            <th>Cena za deň</th>
            <th>Stav</th>
            <th>Akcie</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td data-label="Názov"><strong><?= e($item->getName()) ?></strong></td>
                <td data-label="Kategória"><?= e($categories[$item->getCategoryId()]->getName()) ?></td>
                <td data-label="Cena za deň"><?= e($item->getFormattedPrice()) ?>&nbsp;&euro;</td>
                <td data-label="Stav">
                    <span class="badge <?= $item->getStatus() === 'available' ? '' : 'badge-off' ?>"><?= e($item->getStatusLabel()) ?></span>
                </td>
                <td data-label="Akcie">
                    <div class="actions">
                        <a class="btn btn-sm" href="<?= $link->url('equipment.detail', ['id' => $item->getId()]) ?>">Detail</a>
                        <a class="btn btn-sm" href="<?= $link->url('equipment.edit', ['id' => $item->getId()]) ?>">Upraviť</a>
                        <form action="<?= $link->url('equipment.delete') ?>" method="post">
                            <input type="hidden" name="id" value="<?= $item->getId() ?>">
                            <button type="submit" class="btn btn-sm">Zmazať</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>