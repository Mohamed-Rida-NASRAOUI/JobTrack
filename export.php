<?php
// Export CSV des candidatures, ou des relances avec ?table=relances
require __DIR__ . '/includes/init.php';

if (champ_get('table') === 'relances') {
    $nom = 'relances';
    $lignes = [[t('numero_candidature'), t('entreprise'), t('poste'), t('relance_date'), t('relance_note')]];
    $requete = $pdo->query(
        'SELECT r.candidature_id, c.entreprise, c.poste, r.date_relance, r.note
         FROM relances r JOIN candidatures c ON c.id = r.candidature_id
         ORDER BY r.date_relance, r.id'
    );
    foreach ($requete as $r) {
        $lignes[] = array_values($r);
    }
} else {
    $nom = 'candidatures';
    $lignes = [[
        t('numero'), t('entreprise'), t('poste'), t('ville'), t('lien'), t('date_envoi'), t('statut'),
        t('contact'), t('contrat'), t('entretien_obtenu'), t('derniere_relance'), t('notes'),
    ]];
    foreach (lire_candidatures() as $c) {
        $lignes[] = [
            $c['id'], $c['entreprise'], $c['poste'], $c['ville'], $c['lien'], $c['date_envoi'],
            t('statut_' . $c['statut']), $c['contact'], t('contrat_' . $c['contrat']),
            t($c['entretien_obtenu'] ? 'oui' : 'non'), $c['derniere_relance'] ?? '', $c['notes'],
        ];
    }
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="jobtrack-' . $nom . '-' . date('Y-m-d') . '.csv"');

$sortie = fopen('php://output', 'w');
fwrite($sortie, "\xEF\xBB\xBF"); // BOM : Excel reconnaît l'UTF-8 et affiche les accents
foreach ($lignes as $ligne) {
    // Une apostrophe empêche Excel de prendre un texte (« +33… », « - point ») pour une formule.
    $ligne = array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $ligne);
    fputcsv($sortie, $ligne, ';', '"', '');
}
