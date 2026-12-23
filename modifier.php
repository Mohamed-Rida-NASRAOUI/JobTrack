<?php
// Modifier ou supprimer une candidature, noter ou supprimer une relance.
require __DIR__ . '/includes/init.php';

$id = (int) champ_get('id');
$requete = $pdo->prepare('SELECT * FROM candidatures WHERE id = ?');
$requete->execute([$id]);
$enregistree = $requete->fetch();
if (!$enregistree) {
    message('erreur', t('erreur_introuvable'));
    rediriger('candidatures.php');
}

$c = $enregistree;
$erreurs = [];
$relance = ['date' => date('Y-m-d'), 'note' => ''];
$erreur_relance = '';
$relance_possible = !in_array($enregistree['statut'], ['acceptee', 'refusee'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch (champ_post('action')) {
        case 'enregistrer':
            [$c, $erreurs] = lire_formulaire();
            if (!$erreurs) {
                $pdo->prepare(
                    'UPDATE candidatures SET
                        entreprise = :entreprise, poste = :poste, ville = :ville, lien = :lien,
                        date_envoi = :date_envoi, statut = :statut, contact = :contact, contrat = :contrat,
                        notes = :notes, entretien_obtenu = :entretien_obtenu
                     WHERE id = :id'
                )->execute($c + ['id' => $id]);
                message('succes', t('ok_modification'));
                rediriger("modifier.php?id=$id");
            }
            message('erreur', t('erreur_formulaire'));
            break;

        case 'supprimer':
            // Les relances liées sont supprimées par la base (ON DELETE CASCADE).
            $pdo->prepare('DELETE FROM candidatures WHERE id = ?')->execute([$id]);
            message('succes', t('ok_suppression'));
            rediriger('candidatures.php');

        case 'relancer':
            if (!$relance_possible) {
                rediriger("modifier.php?id=$id");
            }
            $relance = ['date' => champ_post('date_relance'), 'note' => champ_post('note')];
            if (!date_valide($relance['date'])) {
                $erreur_relance = t('erreur_date');
            } elseif ($relance['date'] > date('Y-m-d')) {
                $erreur_relance = t('erreur_date_future');
            } elseif ($relance['date'] < $enregistree['date_envoi']) {
                $erreur_relance = t('erreur_relance_avant');
            } elseif (mb_strlen($relance['note']) > 500) {
                $erreur_relance = t('erreur_trop_long', 500);
            } else {
                $pdo->beginTransaction();
                $pdo->prepare('INSERT INTO relances (candidature_id, date_relance, note) VALUES (?, ?, ?)')
                    ->execute([$id, $relance['date'], $relance['note']]);
                $pdo->prepare("UPDATE candidatures SET statut = 'relancee' WHERE id = ? AND statut = 'envoyee'")
                    ->execute([$id]);
                $pdo->commit();
                message('succes', t('ok_relance'));
                rediriger("modifier.php?id=$id");
            }
            break;

        case 'supprimer_relance':
            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM relances WHERE id = ? AND candidature_id = ?')
                ->execute([(int) champ_post('relance_id'), $id]);
            // Sans aucune relance, « Relancée » redevient « Envoyée ».
            $pdo->prepare(
                "UPDATE candidatures SET statut = 'envoyee' WHERE id = ? AND statut = 'relancee'
                 AND NOT EXISTS (SELECT 1 FROM relances WHERE candidature_id = ?)"
            )->execute([$id, $id]);
            $pdo->commit();
            message('succes', t('ok_relance_supprimee'));
            rediriger("modifier.php?id=$id");
    }
}

$requete = $pdo->prepare('SELECT * FROM relances WHERE candidature_id = ? ORDER BY date_relance DESC, id DESC');
$requete->execute([$id]);
$relances = $requete->fetchAll();
$enregistree['derniere_relance'] = $relances[0]['date_relance'] ?? null;

$titre = $enregistree['entreprise'];
require __DIR__ . '/includes/entete.php';
?>
<h1 class="identite"><?= pastille($enregistree['entreprise']) ?><span><?= h($enregistree['entreprise']) ?></span></h1>
<p class="sous-titre">
    <?= h($enregistree['poste']) ?>
    <?php if (est_a_relancer($enregistree)): ?>
    <strong class="alerte"><?= h(tn('sans_reponse', jours_sans_reponse($enregistree))) ?></strong>
    <?php endif ?>
    <?php if ($enregistree['lien'] !== ''): ?>
    <a href="<?= h($enregistree['lien']) ?>" target="_blank" rel="noopener noreferrer"><?= h(t('voir_offre')) ?></a>
    <?php endif ?>
</p>

<div class="colonnes">
<form method="post" action="modifier.php?id=<?= $id ?>">
    <?php require __DIR__ . '/includes/formulaire.php' ?>
    <button class="bouton" name="action" value="enregistrer"><?= h(t('enregistrer')) ?></button>
</form>

<div>
<section id="relances">
    <h2><?= h(t('relances')) ?></h2>
    <?php if ($relance_possible): ?>
    <form method="post" action="modifier.php?id=<?= $id ?>#relances">
        <?= champ_jeton() ?>
        <?php if ($erreur_relance !== ''): ?>
        <p class="message erreur" role="alert"><?= h($erreur_relance) ?></p>
        <?php endif ?>
        <div class="champ">
            <label for="date_relance"><?= h(t('relance_date')) ?></label>
            <input type="date" id="date_relance" name="date_relance" value="<?= h($relance['date']) ?>"
                   min="<?= h($enregistree['date_envoi']) ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="champ">
            <label for="note"><?= h(t('relance_note')) ?></label>
            <input id="note" name="note" value="<?= h($relance['note']) ?>" maxlength="500" placeholder="<?= h(t('relance_exemple')) ?>">
        </div>
        <button class="bouton secondaire" name="action" value="relancer"><?= h(t('noter_relance')) ?></button>
    </form>
    <?php else: ?>
    <p class="discret"><?= h(t('relances_terminee')) ?></p>
    <?php endif ?>

    <?php if ($relances): ?>
    <ul class="historique">
        <?php foreach ($relances as $r): ?>
        <li>
            <div>
                <strong><?= h(afficher_date($r['date_relance'])) ?></strong>
                <?php if ($r['note'] !== ''): ?><span><?= h($r['note']) ?></span><?php endif ?>
            </div>
            <form method="post" action="modifier.php?id=<?= $id ?>" data-confirmer="<?= h(t('confirmer_relance')) ?>">
                <?= champ_jeton() ?>
                <input type="hidden" name="relance_id" value="<?= $r['id'] ?>">
                <button class="lien" name="action" value="supprimer_relance"
                        aria-label="<?= h(t('supprimer') . ' ' . afficher_date($r['date_relance'])) ?>"><?= h(t('supprimer')) ?></button>
            </form>
        </li>
        <?php endforeach ?>
    </ul>
    <?php elseif ($relance_possible): ?>
    <p class="discret"><?= h(t('relances_aucune')) ?></p>
    <?php endif ?>
</section>

<section>
    <h2><?= h(t('suppression_titre')) ?></h2>
    <p class="discret"><?= h(t('suppression_aide')) ?></p>
    <form method="post" action="modifier.php?id=<?= $id ?>" data-confirmer="<?= h(t('confirmer_candidature')) ?>">
        <?= champ_jeton() ?>
        <button class="bouton danger" name="action" value="supprimer"><?= h(t('supprimer')) ?></button>
    </form>
</section>
</div>
</div>
<?php require __DIR__ . '/includes/pied.php';
