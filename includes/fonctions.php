<?php

declare(strict_types=1);

const LANGUES  = ['fr', 'en'];
const STATUTS  = ['envoyee', 'relancee', 'entretien', 'acceptee', 'refusee'];
const CONTRATS = ['stage', 'alternance', 'job_etudiant'];

// Statuts « sans réponse » : les seuls qui peuvent être à relancer.
const STATUTS_EN_ATTENTE = ['envoyee', 'relancee'];

// --- Affichage ---------------------------------------------------------

/** Échappe un texte avant de l'afficher dans la page. */
function h(string|int $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Texte de l'interface dans la langue choisie. */
function t(string $cle, string|int ...$valeurs): string
{
    global $textes;
    $texte = $textes[$cle] ?? $cle;
    return $valeurs ? sprintf($texte, ...$valeurs) : $texte;
}

/** Comme t(), avec accord en nombre : utilise la clé suivie de _un ou _plusieurs. */
function tn(string $cle, int $nombre): string
{
    global $langue;
    $singulier = $langue === 'fr' ? $nombre < 2 : $nombre === 1;
    return t($cle . ($singulier ? '_un' : '_plusieurs'), $nombre);
}

function afficher_date(string $date): string
{
    global $langue;
    return date($langue === 'fr' ? 'd/m/Y' : 'j M Y', strtotime($date));
}

/** Pastille ronde avec les initiales de l'entreprise ; la même entreprise garde la même teinte. */
function pastille(string $entreprise): string
{
    $mots = preg_split('/[^\p{L}\p{N}]+/u', $entreprise, -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
    $initiales = mb_substr($mots[0], 0, 1) . (count($mots) > 1 ? mb_substr(end($mots), 0, 1) : '');
    $teinte = crc32($entreprise) % 5 + 1;
    return '<span class="pastille teinte-' . $teinte . '" aria-hidden="true">' . h(mb_strtoupper($initiales)) . '</span>';
}

function champ_jeton(): string
{
    return '<input type="hidden" name="jeton" value="' . h($_SESSION['jeton']) . '">';
}

/** Balises <option> d'une liste de codes traduits (statut_..., contrat_...). */
function options(array $codes, string $prefixe, string $choisi): string
{
    $html = '';
    foreach ($codes as $code) {
        $html .= '<option value="' . h($code) . '"' . ($code === $choisi ? ' selected' : '') . '>'
            . h(t($prefixe . $code)) . '</option>';
    }
    return $html;
}

// --- Requêtes et navigation --------------------------------------------

function champ_get(string $nom): string
{
    return is_string($_GET[$nom] ?? null) ? trim($_GET[$nom]) : '';
}

function champ_post(string $nom): string
{
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

function rediriger(string $adresse): void
{
    header('Location: ' . $adresse);
    exit;
}

/** Message affiché une seule fois, sur la page suivante. */
function message(string $type, string $texte): void
{
    $_SESSION['messages'][] = [$type, $texte];
}

// --- Dates et règle de relance -----------------------------------------

function date_valide(string $date): bool
{
    $lue = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return $lue !== false && $lue->format('Y-m-d') === $date && $date >= '2000-01-01';
}

/** Jours écoulés depuis le dernier envoi ou la dernière relance. */
function jours_sans_reponse(array $candidature): int
{
    $derniere = max($candidature['date_envoi'], $candidature['derniere_relance'] ?? '');
    $jours = (new DateTimeImmutable($derniere))->diff(new DateTimeImmutable('today'));
    return $jours->invert ? 0 : $jours->days;
}

function est_a_relancer(array $candidature): bool
{
    global $delai;
    return in_array($candidature['statut'], STATUTS_EN_ATTENTE, true)
        && jours_sans_reponse($candidature) >= $delai;
}

// --- Base de données ---------------------------------------------------

function lire_delai(): int
{
    global $pdo;
    $valeur = $pdo->query("SELECT valeur FROM reglages WHERE cle = 'delai_relance'")->fetchColumn();
    return $valeur === false ? 10 : (int) $valeur;
}

/** Candidatures avec la date de leur dernière relance ; filtres vides = toutes. */
function lire_candidatures(string $statut = '', string $contrat = ''): array
{
    global $pdo;
    $conditions = [];
    $valeurs = [];
    if ($statut !== '') {
        $conditions[] = 'c.statut = ?';
        $valeurs[] = $statut;
    }
    if ($contrat !== '') {
        $conditions[] = 'c.contrat = ?';
        $valeurs[] = $contrat;
    }
    $requete = $pdo->prepare(
        'SELECT c.*, (SELECT MAX(r.date_relance) FROM relances r WHERE r.candidature_id = c.id) AS derniere_relance
         FROM candidatures c'
        . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '')
        . ' ORDER BY c.date_envoi DESC, c.id DESC'
    );
    $requete->execute($valeurs);
    return $requete->fetchAll();
}

// --- Formulaire d'une candidature --------------------------------------

/** Lit et vérifie le formulaire. Retourne [données, erreurs par champ]. */
function lire_formulaire(): array
{
    $c = [];
    foreach (['entreprise', 'poste', 'ville', 'lien', 'date_envoi', 'statut', 'contact', 'contrat', 'notes'] as $champ) {
        $c[$champ] = champ_post($champ);
    }
    // Une candidature en entretien compte forcément comme entretien obtenu.
    $c['entretien_obtenu'] = (int) (champ_post('entretien_obtenu') === '1' || $c['statut'] === 'entretien');

    // « www.site.fr/offre » est accepté et complété.
    if ($c['lien'] !== '' && !str_contains($c['lien'], '://')) {
        $c['lien'] = 'https://' . $c['lien'];
    }

    $erreurs = [];
    $maximums = ['entreprise' => 150, 'poste' => 150, 'ville' => 100, 'lien' => 2000, 'contact' => 255, 'notes' => 15000];
    foreach ($maximums as $champ => $maximum) {
        if (mb_strlen($c[$champ]) > $maximum) {
            $erreurs[$champ] = t('erreur_trop_long', $maximum);
        }
    }
    foreach (['entreprise', 'poste'] as $champ) {
        if ($c[$champ] === '') {
            $erreurs[$champ] = t('erreur_obligatoire');
        }
    }
    if ($c['lien'] !== '' && !preg_match('~^https?://[^\s/]+\S*$~i', $c['lien'])) {
        $erreurs['lien'] = t('erreur_lien');
    }
    if (!date_valide($c['date_envoi'])) {
        $erreurs['date_envoi'] = t('erreur_date');
    } elseif ($c['date_envoi'] > date('Y-m-d')) {
        $erreurs['date_envoi'] = t('erreur_date_future');
    }
    if (!in_array($c['statut'], STATUTS, true)) {
        $erreurs['statut'] = t('erreur_choix');
    }
    if (!in_array($c['contrat'], CONTRATS, true)) {
        $erreurs['contrat'] = t('erreur_choix');
    }
    return [$c, $erreurs];
}
