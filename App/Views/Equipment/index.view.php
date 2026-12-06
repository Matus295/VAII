<?php

/** @var \App\Models\Equipment[] $items */
/** @var \App\Models\Category[] $categories category id => Category */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

// Tlačidlá na úpravu dát vidí len admin (oprávnenie sa kontroluje aj na serveri v EquipmentController)
$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
    <div class="page-header">
        <h1>Katalóg vybavenia</h1>
        <?php if ($isAdmin) { ?>
            <a class="btn btn-primary" href="<?= $link->url('equipment.add') ?>">Pridať vybavenie</a>
        <?php } ?>
    </div>

<?php if (empty($items)) { ?>
    <p class="note">V katalógu zatiaľ nie je žiadne vybavenie.</p>
<?php } else { ?>
    <!-- Filtrovanie a triedenie katalógu (obsluhuje public/js/catalog.js) -->
    <form class="card" id="catalog-filter" action="#">
        <div class="form-row">
            <label for="filter-search">Hľadať v názve
                <input type="search" id="filter-search" placeholder="Napr. Trek">
            </label>
            <label for="filter-category">Kategória
                <select id="filter-category">
                    <option value="">Všetky kategórie</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= $category->getId() ?>"><?= e($category->getName()) ?></option>
                    <?php } ?>
                </select>
            </label>
            <label for="filter-status">Stav
                <select id="filter-status">
                    <option value="">Všetky stavy</option>
                    <?php foreach (\App\Models\Equipment::STATUSES as $value => $label) { ?>
                        <option value="<?= e($value) ?>"><?= e($label) ?></option>
                    <?php } ?>
                </select>
            </label>
        </div>
        <div class="form-row">
            <label for="filter-price">Maximálna cena za deň (&euro;)
                <input type="number" id="filter-price" min="0" step="any" placeholder="Napr. 20">
            </label>
            <label for="filter-sort">Zoradiť podľa
                <select id="filter-sort">
                    <option value="name-asc">Názov (A &rarr; Z)</option>
                    <option value="name-desc">Názov (Z &rarr; A)</option>
                    <option value="price-asc">Cena (od najlacnejšieho)</option>
                    <option value="price-desc">Cena (od najdrahšieho)</option>
                    <option value="category-asc">Kategória (A &rarr; Z)</option>
                </select>
            </label>
        </div>
        <button type="button" class="btn btn-sm" id="filter-reset">Zrušiť filtre</button>
    </form>

    <table class="items-table" id="catalog-table">
        <caption class="note" id="catalog-counter">Zobrazených záznamov: <?= count($items) ?> z <?= count($items) ?></caption>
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
            <tr data-name="<?= e($item->getName()) ?>"
                data-category-id="<?= $item->getCategoryId() ?>"
                data-category="<?= e($categories[$item->getCategoryId()]->getName()) ?>"
                data-price="<?= e($item->getPricePerDay()) ?>"
                data-status="<?= e($item->getStatus()) ?>">
                <td data-label="Názov"><strong><?= e($item->getName()) ?></strong></td>
                <td data-label="Kategória"><?= e($categories[$item->getCategoryId()]->getName()) ?></td>
                <td data-label="Cena za deň"><?= e($item->getFormattedPrice()) ?>&nbsp;&euro;</td>
                <td data-label="Stav">
                    <span class="badge <?= $item->getStatus() === 'available' ? '' : 'badge-off' ?>"><?= e($item->getStatusLabel()) ?></span>
                </td>
                <td data-label="Akcie">
                    <div class="actions">
                        <a class="btn btn-sm" href="<?= $link->url('equipment.detail', ['id' => $item->getId()]) ?>">Detail</a>
                        <?php if ($isAdmin) { ?>
                            <a class="btn btn-sm" href="<?= $link->url('equipment.edit', ['id' => $item->getId()]) ?>">Upraviť</a>
                            <form action="<?= $link->url('equipment.delete') ?>" method="post">
                                <input type="hidden" name="id" value="<?= $item->getId() ?>">
                                <button type="submit" class="btn btn-sm">Zmazať</button>
                            </form>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <p class="note" id="catalog-empty" hidden>Žiadne vybavenie nezodpovedá zvoleným filtrom.</p>
    <script src="<?= $link->asset('js/catalog.js') ?>?v=<?= filemtime(__DIR__ . '/../../../public/js/catalog.js') ?>"></script>
<?php } ?>