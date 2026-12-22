<?php
// Réglages de connexion par défaut (XAMPP et WAMP : utilisateur root sans mot de passe).
// Pour les changer, créer includes/config.local.php qui retourne seulement les
// valeurs différentes, par exemple : <?php return ['port' => 3307];

$config = [
    'hote'         => '127.0.0.1',
    'port'         => 3306,
    'base'         => 'jobtrack',
    'utilisateur'  => 'root',
    'mot_de_passe' => '',
    'fuseau'       => 'Europe/Paris',
];

if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

return $config;
