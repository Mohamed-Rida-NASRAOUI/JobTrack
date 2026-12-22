<?php
// Tableau de bord : les candidatures à relancer, la plus ancienne d'abord.
require __DIR__ . '/includes/init.php';

$lignes = array_filter(lire_candidatures(), 'est_a_relancer');
usort($lignes, fn($a, $b) => jours_sans_reponse($b) <=> jours_sans_reponse($a));

$titre = t('menu_tableau');
require __DIR__ . '/includes/entete.php';
?>
<?php if ($lignes): ?>
<h1 class="urgent"><?= h(tn('tableau_titre', count($lignes))) ?></h1>
<p class="discret"><?= h(tn('tableau_regle', $delai)) ?> <a href="reglages.php"><?= h(t('changer_delai')) ?></a></p>
<?php require __DIR__ . '/includes/tableau.php' ?>
<?php else: ?>
<h1><?= h(t('tableau_rien_titre')) ?></h1>
<p class="discret"><?= h(tn('tableau_rien', $delai)) ?> <a href="reglages.php"><?= h(t('changer_delai')) ?></a></p>
<p><a class="bouton" href="ajouter.php"><?= h(t('ajouter_premiere')) ?></a></p>
<?php endif ?>
<?php require __DIR__ . '/includes/pied.php';
