<?php
require __DIR__ . '/includes/init.php';

$valeur = (string) $delai;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeur = champ_post('delai');
    if (filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 365]]) === false) {
        $erreur = t('erreur_delai');
    } else {
        $pdo->prepare("REPLACE INTO reglages (cle, valeur) VALUES ('delai_relance', ?)")->execute([(int) $valeur]);
        message('succes', t('ok_reglages'));
        rediriger('reglages.php');
    }
}

$titre = t('menu_reglages');
require __DIR__ . '/includes/entete.php';
?>
<h1><?= h($titre) ?></h1>
<form method="post" action="reglages.php">
    <?= champ_jeton() ?>
    <div class="champ court">
        <label for="delai"><?= h(t('delai')) ?></label>
        <input type="number" id="delai" name="delai" value="<?= h($valeur) ?>" min="1" max="365" required aria-describedby="aide-delai"<?= $erreur !== '' ? ' aria-invalid="true"' : '' ?>>
        <?php if ($erreur !== ''): ?><span class="erreur-champ" role="alert"><?= h($erreur) ?></span><?php endif ?>
    </div>
    <p class="discret" id="aide-delai"><?= h(t('delai_aide')) ?></p>
    <button class="bouton"><?= h(t('enregistrer')) ?></button>
</form>

<h2><?= h(t('export_titre')) ?></h2>
<p class="discret"><?= h(t('export_aide')) ?></p>
<p class="boutons">
    <a class="bouton secondaire" href="export.php"><?= h(t('export_candidatures')) ?></a>
    <a class="bouton secondaire" href="export.php?table=relances"><?= h(t('export_relances')) ?></a>
</p>
<?php require __DIR__ . '/includes/pied.php';
