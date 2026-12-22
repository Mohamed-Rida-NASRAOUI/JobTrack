<?php
// Inclus au début de chaque page : configuration, session, langue, base de données.

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['fuseau']);

require __DIR__ . '/fonctions.php';

session_name('jobtrack');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// Bouton FR/EN : on retient le choix un an, puis on recharge la page sans ?lang=
if (in_array(champ_get('lang'), LANGUES, true)) {
    setcookie('jobtrack_langue', champ_get('lang'), ['expires' => time() + 31536000, 'samesite' => 'Lax']);
    $parametres = $_GET;
    unset($parametres['lang']);
    rediriger(basename($_SERVER['SCRIPT_NAME']) . ($parametres ? '?' . http_build_query($parametres) : ''));
}

$langue = $_COOKIE['jobtrack_langue'] ?? 'fr';
if (!in_array($langue, LANGUES, true)) {
    $langue = 'fr';
}
$textes = require __DIR__ . "/lang/$langue.php";

try {
    $pdo = new PDO(
        "mysql:host={$config['hote']};port={$config['port']};dbname={$config['base']};charset=utf8mb4",
        $config['utilisateur'],
        $config['mot_de_passe'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    $delai = lire_delai();
} catch (PDOException $e) {
    http_response_code(500);
    $titre = t('erreur_base_titre');
    $menu = false;
    require __DIR__ . '/entete.php';
    echo '<h1>' . h($titre) . '</h1><p>' . h(t('erreur_base_aide')) . '</p>';
    echo '<p class="discret">' . h($e->getMessage()) . '</p>';
    require __DIR__ . '/pied.php';
    exit;
}

// Tout formulaire doit contenir le jeton de la session (protection CSRF).
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['jeton'], champ_post('jeton'))) {
    message('erreur', t('erreur_jeton'));
    rediriger('index.php');
}
