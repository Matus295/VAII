<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Aktuálny kontrolér a akcia (na zvýraznenie položky v menu)
$currentController = strtolower($_GET['c'] ?? 'home');

// Položky hlavného menu: [popis, cieľ pre $link->url(), kontrolér pre zvýraznenie, CSS trieda odkazu]
// "Moje rezervácie" a "Admin" zatiaľ nemajú vlastnú stránku, preto vedú na úvodnú stránku.
$menu = [
    ['Domov', 'home.index', 'home', ''],
    ['Katalóg vybavenia', 'equipment.index', 'equipment', ''],
    ['Kategórie', 'category.index', 'category', ''],
    ['Moje rezervácie', 'home.index', null, ''],
    ['Admin', 'home.index', null, 'muted'],
];
?>
<!DOCTYPE html>
<html lang="sk-SK">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GearRent – požičovňa športového vybavenia">
    <meta name="author" content="Matúš Remeň">
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../../../public/css/style.css') ?>" type="text/css">
    <title><?= App\Configuration::APP_NAME ?> – požičovňa športového vybavenia</title>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <span class="logo" aria-hidden="true">GR</span>
            <span class="brand-name"><?= App\Configuration::APP_NAME ?></span>
        </a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Zobraziť alebo skryť menu">
        <label for="nav-toggle" class="nav-burger">&#9776; Menu</label>
        <nav class="main-nav" aria-label="Hlavné menu">
            <ul>
                <?php foreach ($menu as [$label, $target, $controller, $cssClass]) {
                    $attributes = $cssClass !== '' ? ' class="' . $cssClass . '"' : '';
                    if ($controller !== null && $controller === $currentController) {
                        $attributes .= ' aria-current="page"';
                    }
                    ?>
                    <li><a href="<?= $link->url($target) ?>"<?= $attributes ?>><?= $label ?></a></li>
                <?php } ?>
            </ul>
        </nav>
        <div class="user-box">
            <strong>Jana Nováková &#9662;</strong>
            <span class="note">Zákazník &middot; Môj profil &middot; <a href="<?= $link->url('home.index') ?>">Odhlásiť sa</a></span>
        </div>
    </div>
</header>
<main class="container site-main">
    <?= $contentHTML ?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> <?= App\Configuration::APP_NAME ?> &middot; Požičovňa športového vybavenia</p>
        <ul>
            <li><a href="<?= $link->url('home.index') ?>">Kontakt</a></li>
            <li><a href="<?= $link->url('home.index') ?>">Podmienky prenájmu</a></li>
            <li><a href="<?= $link->url('home.index') ?>">Ochrana osobných údajov</a></li>
        </ul>
    </div>
</footer>
</body>
</html>
