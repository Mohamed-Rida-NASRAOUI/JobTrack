<?php
// Liste des candidatures, avec filtres par statut et par type de contrat.
require __DIR__ . '/includes/init.php';

$statut = in_array(champ_get('statut'), STATUTS, true) ? champ_get('statut') : '';
$contrat = in_array(champ_get('contrat'), CONTRATS, true) ? champ_get('contrat') : '';
$filtre = $statut !== '' || $contrat !== '';
$lignes = lire_candidatures($statut, $contrat);

$titre = t('menu_liste');
require __DIR__ . '/includes/entete.php';
?>
<h1><?= h($titre) ?></h1>
<?php if ($lignes || $filtre): ?>
<form class="filtres" method="get" action="candidatures.php">
    <div class="champ">
        <label for="statut"><?= h(t('statut')) ?></label>
        <select id="statut" name="statut" data-envoi-auto>
            <option value=""><?= h(t('tous_statuts')) ?></option>
            <?= options(STATUTS, 'statut_', $statut) ?>
        </select>
    </div>
    <div class="champ">
        <label for="contrat"><?= h(t('contrat')) ?></label>
        <select id="contrat" name="contrat" data-envoi-auto>
            <option value=""><?= h(t('tous_contrats')) ?></option>
            <?= options(CONTRATS, 'contrat_', $contrat) ?>
        </select>
    </div>
    <noscript><button class="bouton secondaire"><?= h(t('filtrer')) ?></button></noscript>
    <?php if ($filtre): ?><a href="candidatures.php"><?= h(t('effacer_filtres')) ?></a><?php endif ?>
    <a class="a-droite" href="export.php"><?= h(t('export_csv')) ?></a>
</form>
<?php endif ?>
<?php if ($lignes): ?>
<p class="discret"><?= h(tn('resultats', count($lignes))) ?></p>
<?php require __DIR__ . '/includes/tableau.php' ?>
<?php elseif ($filtre): ?>
<p><?= h(t('liste_vide_filtre')) ?></p>
<?php else: ?>
<p><?= h(t('liste_vide')) ?></p>
<p><a class="bouton" href="ajouter.php"><?= h(t('ajouter_premiere')) ?></a></p>
<?php endif ?>
<?php require __DIR__ . '/includes/pied.php';
