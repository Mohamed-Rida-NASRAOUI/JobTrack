<?php
require __DIR__ . '/includes/init.php';

$par_statut = array_fill_keys(STATUTS, 0);
foreach ($pdo->query('SELECT statut, COUNT(*) AS nombre FROM candidatures GROUP BY statut') as $ligne) {
    $par_statut[$ligne['statut']] = (int) $ligne['nombre'];
}
$total = array_sum($par_statut);
$entretiens = (int) $pdo->query('SELECT COUNT(*) FROM candidatures WHERE entretien_obtenu = 1')->fetchColumn();
$reponses = $par_statut['entretien'] + $par_statut['acceptee'] + $par_statut['refusee'];
$taux = $total > 0 ? t('pourcentage', (string) round(100 * $reponses / $total)) : '–';

$titre = t('menu_stats');
require __DIR__ . '/includes/entete.php';
?>
<h1><?= h($titre) ?></h1>
<dl class="chiffres">
    <div><dt><?= h(t('stats_total')) ?></dt><dd><?= $total ?></dd></div>
    <div><dt><?= h(t('stats_entretiens')) ?></dt><dd><?= $entretiens ?></dd></div>
    <div><dt><?= h(t('stats_taux')) ?></dt><dd><?= h($taux) ?></dd></div>
</dl>
<p class="discret"><?= h(t('stats_taux_aide')) ?></p>

<h2><?= h(t('stats_repartition')) ?></h2>
<table class="repartition">
    <thead><tr><th><?= h(t('statut')) ?></th><th><?= h(t('nombre')) ?></th><th></th></tr></thead>
    <tbody>
    <?php foreach ($par_statut as $statut => $nombre): ?>
        <tr>
            <td><a href="candidatures.php?statut=<?= $statut ?>"><?= h(t('statut_' . $statut)) ?></a></td>
            <td class="date"><?= $nombre ?></td>
            <td class="jauge"><span style="width: <?= $total > 0 ? round(100 * $nombre / $total) : 0 ?>%"></span></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/pied.php';
