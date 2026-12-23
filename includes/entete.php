<?php
// Variables attendues : $titre. Facultative : $menu = false pour masquer la navigation.
$page = basename($_SERVER['SCRIPT_NAME']);
$liens = [
    'index.php'        => 'menu_tableau',
    'candidatures.php' => 'menu_liste',
    'statistiques.php' => 'menu_stats',
    'reglages.php'     => 'menu_reglages',
];
$autre = $langue === 'fr' ? 'en' : 'fr';
?>
<!DOCTYPE html>
<html lang="<?= h($langue) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre) ?> · JobTrack</title>
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
    <script src="assets/app.js" defer></script>
</head>
<body>
<header class="barre">
    <div class="barre-contenu">
        <a class="logo" href="index.php">JobTrack</a>
        <?php if ($menu ?? true): ?>
        <nav aria-label="<?= h(t('menu')) ?>">
            <?php foreach ($liens as $adresse => $cle): ?>
            <a href="<?= $adresse ?>"<?= $page === $adresse ? ' aria-current="page"' : '' ?>><?= h(t($cle)) ?></a>
            <?php endforeach ?>
        </nav>
        <a class="bouton" href="ajouter.php"><?= h(t('menu_ajouter')) ?></a>
        <?php endif ?>
        <a class="langue" href="?<?= h(http_build_query(array_merge($_GET, ['lang' => $autre]))) ?>"
           lang="<?= $autre ?>" aria-label="<?= $autre === 'en' ? 'Switch to English' : 'Passer en français' ?>">
            <span<?= $langue === 'fr' ? ' class="actif"' : '' ?>>FR</span>/<span<?= $langue === 'en' ? ' class="actif"' : '' ?>>EN</span>
        </a>
    </div>
</header>
<main>
<?php foreach ($_SESSION['messages'] ?? [] as [$type, $texte]): ?>
    <p class="message <?= h($type) ?>" role="status"><?= h($texte) ?></p>
<?php endforeach; unset($_SESSION['messages']); ?>
