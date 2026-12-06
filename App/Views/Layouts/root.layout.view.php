<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Aktuálny kontrolér a akcia (na zvýraznenie položky v menu)
$currentController = strtolower($_GET['c'] ?? 'home');

$isLoggedIn = $user->isLoggedIn();
$isAdmin = $isLoggedIn && $user->isAdmin();

// Položky hlavného menu: [popis, cieľ pre $link->url(), kontrolér pre zvýraznenie, CSS trieda odkazu, zobraziť?]
// Položky podľa oprávnení sa zobrazujú len tým, ktorí na ne majú nárok (samotná ochrana je na serveri v kontroléroch).
// "Moje rezervácie" zatiaľ nemajú vlastnú stránku, preto vedú na úvodnú stránku.
$menu = [
        ['Domov', 'home.index', 'home', '', true],
        ['Katalóg vybavenia', 'equipment.index', 'equipment', '', true],
        ['Kategórie', 'category.index', 'category', '', true],
        ['Moje rezervácie', 'home.index', null, '', $isLoggedIn],
        ['Admin', 'admin.index', 'admin', 'muted', $isAdmin],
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
                <?php foreach ($menu as [$label, $target, $controller, $cssClass, $visible]) {
                    if (!$visible) {
                        continue;
                    }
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
            <?php if ($isLoggedIn) { ?>
                <strong><?= e($user->getName()) ?></strong>
                <span class="note"><?= e($user->getRoleLabel()) ?> &middot; <a href="<?= $link->url('auth.logout') ?>">Odhlásiť sa</a></span>
            <?php } else { ?>
                <strong>Návštevník</strong>
                <span class="note"><a href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a> &middot; <a href="<?= $link->url('auth.register') ?>">Registrovať sa</a></span>
            <?php } ?>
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
