<?php
require __DIR__ . '/includes/init.php';

$erreurs = [];
$c = [
    'entreprise' => '', 'poste' => '', 'ville' => '', 'lien' => '', 'date_envoi' => date('Y-m-d'),
    'statut' => 'envoyee', 'contact' => '', 'contrat' => '', 'notes' => '', 'entretien_obtenu' => 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$c, $erreurs] = lire_formulaire();
    if (!$erreurs) {
        $pdo->prepare(
            'INSERT INTO candidatures
                (entreprise, poste, ville, lien, date_envoi, statut, contact, contrat, notes, entretien_obtenu)
             VALUES
                (:entreprise, :poste, :ville, :lien, :date_envoi, :statut, :contact, :contrat, :notes, :entretien_obtenu)'
        )->execute($c);
        message('succes', t('ok_ajout'));
        rediriger('candidatures.php');
    }
    message('erreur', t('erreur_formulaire'));
}

$titre = t('ajouter_titre');
require __DIR__ . '/includes/entete.php';
?>
<h1><?= h($titre) ?></h1>
<form method="post" action="ajouter.php">
    <?php require __DIR__ . '/includes/formulaire.php' ?>
    <button class="bouton"><?= h(t('enregistrer')) ?></button>
</form>
<?php require __DIR__ . '/includes/pied.php';
