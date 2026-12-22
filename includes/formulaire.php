<?php
// Champs d'une candidature, communs à l'ajout et à la modification.
// Variables attendues : $c (données) et $erreurs.

$attributs = function (string $champ) use ($erreurs): string {
    return 'id="' . $champ . '" name="' . $champ . '"'
        . (isset($erreurs[$champ]) ? ' aria-invalid="true" aria-describedby="erreur-' . $champ . '"' : '');
};
$erreur = function (string $champ) use ($erreurs): string {
    return isset($erreurs[$champ])
        ? '<span class="erreur-champ" id="erreur-' . $champ . '">' . h($erreurs[$champ]) . '</span>' : '';
};
?>
<?= champ_jeton() ?>
<p class="discret"><?= h(t('aide_obligatoire')) ?></p>
<div class="grille">
    <div class="champ">
        <label for="entreprise"><?= h(t('entreprise')) ?> *</label>
        <input <?= $attributs('entreprise') ?> value="<?= h($c['entreprise']) ?>" maxlength="150" required>
        <?= $erreur('entreprise') ?>
    </div>
    <div class="champ">
        <label for="poste"><?= h(t('poste')) ?> *</label>
        <input <?= $attributs('poste') ?> value="<?= h($c['poste']) ?>" maxlength="150" required>
        <?= $erreur('poste') ?>
    </div>
    <div class="champ">
        <label for="contrat"><?= h(t('contrat')) ?> *</label>
        <select <?= $attributs('contrat') ?> required>
            <option value=""><?= h(t('choisir')) ?></option>
            <?= options(CONTRATS, 'contrat_', $c['contrat']) ?>
        </select>
        <?= $erreur('contrat') ?>
    </div>
    <div class="champ">
        <label for="ville"><?= h(t('ville')) ?></label>
        <input <?= $attributs('ville') ?> value="<?= h($c['ville']) ?>" maxlength="100">
        <?= $erreur('ville') ?>
    </div>
    <div class="champ">
        <label for="date_envoi"><?= h(t('date_envoi')) ?> *</label>
        <input type="date" <?= $attributs('date_envoi') ?> value="<?= h($c['date_envoi']) ?>" max="<?= date('Y-m-d') ?>" required>
        <?= $erreur('date_envoi') ?>
    </div>
    <div class="champ">
        <label for="statut"><?= h(t('statut')) ?> *</label>
        <select <?= $attributs('statut') ?> required><?= options(STATUTS, 'statut_', $c['statut']) ?></select>
        <?= $erreur('statut') ?>
        <label class="case">
            <input type="checkbox" id="entretien_obtenu" name="entretien_obtenu" value="1"<?= $c['entretien_obtenu'] ? ' checked' : '' ?>>
            <?= h(t('entretien_obtenu')) ?>
        </label>
    </div>
    <div class="champ">
        <label for="contact"><?= h(t('contact')) ?></label>
        <input <?= $attributs('contact') ?> value="<?= h($c['contact']) ?>" maxlength="255" placeholder="<?= h(t('contact_exemple')) ?>">
        <?= $erreur('contact') ?>
    </div>
    <div class="champ">
        <label for="lien"><?= h(t('lien')) ?></label>
        <input inputmode="url" <?= $attributs('lien') ?> value="<?= h($c['lien']) ?>" maxlength="2000" placeholder="https://">
        <?= $erreur('lien') ?>
    </div>
    <div class="champ large">
        <label for="notes"><?= h(t('notes')) ?></label>
        <textarea <?= $attributs('notes') ?> rows="6" maxlength="15000"><?= h($c['notes']) ?></textarea>
        <?= $erreur('notes') ?>
    </div>
</div>
