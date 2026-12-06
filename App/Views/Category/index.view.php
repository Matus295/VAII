<?php

/** @var \App\Models\Category[] $categories */
/** @var int[] $counts number of equipment in each category (category id => count) */
/** @var string|null $error */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
    <div class="page-header">
        <h1>Kategórie vybavenia</h1>
        <?php if ($isAdmin) { ?>
            <a class="btn btn-primary" href="<?= $link->url('category.add') ?>">Pridať kategóriu</a>
        <?php } ?>
    </div>

<?php if (!empty($error)) { ?>
    <div class="form-errors" role="alert"><?= e($error) ?></div>
<?php } ?>

<?php if (empty($categories)) { ?>
    <p class="note">Zatiaľ nie je vytvorená žiadna kategória.</p>
<?php } else { ?>
    <table class="items-table">
        <caption class="note">Počet kategórií: <?= count($categories) ?></caption>
        <thead>
        <tr>
            <th>Názov</th>
            <th>Popis</th>
            <th>Vybavenie</th>
            <th>Akcie</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $category) { ?>
            <tr>
                <td data-label="Názov"><strong><?= e($category->getName()) ?></strong></td>
                <td data-label="Popis"><?= e($category->getDescription()) ?></td>
                <td data-label="Vybavenie"><?= (int)($counts[$category->getId()] ?? 0) ?></td>
                <td data-label="Akcie">
                    <div class="actions">
                        <a class="btn btn-sm" href="<?= $link->url('category.detail', ['id' => $category->getId()]) ?>">Detail</a>
                        <?php if ($isAdmin) { ?>
                            <a class="btn btn-sm" href="<?= $link->url('category.edit', ['id' => $category->getId()]) ?>">Upraviť</a>
                            <form action="<?= $link->url('category.delete') ?>" method="post">
                                <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                <button type="submit" class="btn btn-sm">Zmazať</button>
                            </form>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>