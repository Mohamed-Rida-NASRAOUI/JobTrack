<?php
// Tableau de candidatures. Variable attendue : $lignes.
?>
<div class="defile">
<table>
    <thead>
        <tr>
            <th><?= h(t('entreprise')) ?></th>
            <th><?= h(t('contrat')) ?></th>
            <th><?= h(t('date_envoi')) ?></th>
            <th><?= h(t('derniere_relance')) ?></th>
            <th><?= h(t('statut')) ?></th>
            <th><span class="invisible"><?= h(t('actions')) ?></span></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $c): $rouge = est_a_relancer($c); ?>
        <tr<?= $rouge ? ' class="a-relancer"' : '' ?>>
            <td>
                <div class="identite">
                    <?= pastille($c['entreprise']) ?>
                    <div>
                        <a class="entreprise" href="modifier.php?id=<?= $c['id'] ?>"><?= h($c['entreprise']) ?></a>
                        <span class="discret"><?= h($c['poste'] . ($c['ville'] !== '' ? ', ' . $c['ville'] : '')) ?></span>
                    </div>
                </div>
            </td>
            <td><?= h(t('contrat_' . $c['contrat'])) ?></td>
            <td class="date"><?= h(afficher_date($c['date_envoi'])) ?></td>
            <td class="date"><?= $c['derniere_relance'] ? h(afficher_date($c['derniere_relance'])) : '–' ?></td>
            <td>
                <span class="statut <?= h($c['statut']) ?>"><?= h(t('statut_' . $c['statut'])) ?></span>
                <?php if ($rouge): ?>
                <strong class="alerte"><?= h(tn('sans_reponse', jours_sans_reponse($c))) ?></strong>
                <?php endif ?>
            </td>
            <td class="actions">
                <?php if ($rouge): ?>
                <a href="modifier.php?id=<?= $c['id'] ?>#relances"><?= h(t('noter_relance')) ?></a>
                <?php else: ?>
                <a href="modifier.php?id=<?= $c['id'] ?>"><?= h(t('ouvrir')) ?></a>
                <?php endif ?>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
