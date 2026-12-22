<?php

return [
    // Navigation
    'menu'          => 'Menu principal',
    'menu_tableau'  => 'Tableau de bord',
    'menu_liste'    => 'Candidatures',
    'menu_stats'    => 'Statistiques',
    'menu_reglages' => 'Réglages',
    'menu_ajouter'  => 'Ajouter',

    // Champs
    'entreprise'       => 'Entreprise',
    'poste'            => 'Poste',
    'ville'            => 'Ville',
    'lien'             => 'Lien de l’offre',
    'date_envoi'       => 'Date d’envoi',
    'statut'           => 'Statut',
    'contact'          => 'Contact recruteur',
    'contact_exemple'  => 'Nom, e-mail ou téléphone',
    'contrat'          => 'Type de contrat',
    'notes'            => 'Notes',
    'entretien_obtenu' => 'Entretien obtenu',
    'derniere_relance' => 'Dernière relance',

    'statut_envoyee'   => 'Envoyée',
    'statut_relancee'  => 'Relancée',
    'statut_entretien' => 'Entretien',
    'statut_acceptee'  => 'Acceptée',
    'statut_refusee'   => 'Refusée',

    'contrat_stage'        => 'Stage',
    'contrat_alternance'   => 'Alternance',
    'contrat_job_etudiant' => 'Job étudiant',

    // Actions
    'actions'        => 'Actions',
    'ouvrir'         => 'Ouvrir',
    'choisir'        => 'Choisir…',
    'enregistrer'    => 'Enregistrer',
    'supprimer'      => 'Supprimer',
    'noter_relance'  => 'Noter une relance',
    'voir_offre'     => 'Voir l’offre',
    'aide_obligatoire' => 'Les champs marqués * sont obligatoires.',

    // Tableau de bord
    'tableau_titre_un'        => '%d candidature à relancer',
    'tableau_titre_plusieurs' => '%d candidatures à relancer',
    'tableau_regle_un'        => 'Sans réponse depuis au moins %d jour.',
    'tableau_regle_plusieurs' => 'Sans réponse depuis au moins %d jours.',
    'tableau_rien_titre'      => 'Rien à relancer aujourd’hui',
    'tableau_rien_un'         => 'Une candidature apparaît ici après %d jour sans réponse.',
    'tableau_rien_plusieurs'  => 'Une candidature apparaît ici après %d jours sans réponse.',
    'changer_delai'           => 'Changer le délai',
    'sans_reponse_un'         => '%d jour sans réponse',
    'sans_reponse_plusieurs'  => '%d jours sans réponse',

    // Liste
    'tous_statuts'    => 'Tous les statuts',
    'tous_contrats'   => 'Tous les contrats',
    'filtrer'         => 'Filtrer',
    'effacer_filtres' => 'Effacer les filtres',
    'liste_vide'      => 'Aucune candidature pour l’instant.',
    'liste_vide_filtre' => 'Aucune candidature ne correspond à ces filtres.',
    'ajouter_premiere'  => 'Ajouter une candidature',
    'resultats_un'        => '%d candidature',
    'resultats_plusieurs' => '%d candidatures',

    // Ajout et modification
    'ajouter_titre'      => 'Ajouter une candidature',
    'relances'           => 'Relances',
    'relances_aucune'    => 'Aucune relance notée.',
    'relances_terminee'  => 'Cette candidature a reçu une réponse finale : il n’y a plus rien à relancer.',
    'relance_date'       => 'Date de la relance',
    'relance_note'       => 'Note',
    'relance_exemple'    => 'E-mail envoyé, appel…',
    'suppression_titre'  => 'Supprimer la candidature',
    'suppression_aide'   => 'La candidature et ses relances seront effacées définitivement.',
    'confirmer_candidature' => 'Supprimer définitivement cette candidature et ses relances ?',
    'confirmer_relance'     => 'Supprimer cette relance ?',

    // Statistiques
    'stats_total'      => 'Candidatures',
    'stats_entretiens' => 'Entretiens obtenus',
    'stats_taux'       => 'Taux de réponse',
    'stats_taux_aide'  => 'Candidatures en Entretien, Acceptée ou Refusée, divisées par le total.',
    'stats_repartition' => 'Répartition par statut',
    'nombre'           => 'Nombre',
    'pourcentage'      => '%s %%',

    // Réglages et export
    'delai'          => 'Délai de relance, en jours',
    'delai_aide'     => 'Une candidature passe en rouge après ce nombre de jours sans réponse.',
    'export_titre'   => 'Sauvegarder les données',
    'export_aide'    => 'Deux fichiers CSV, à garder comme sauvegarde ou à ouvrir dans Excel.',
    'export_candidatures' => 'Exporter les candidatures',
    'export_relances'     => 'Exporter les relances',
    'export_csv'     => 'Exporter en CSV',
    'numero'         => 'Numéro',
    'numero_candidature' => 'Numéro de candidature',
    'oui'            => 'Oui',
    'non'            => 'Non',

    // Messages
    'ok_ajout'       => 'Candidature ajoutée.',
    'ok_modification' => 'Modifications enregistrées.',
    'ok_suppression' => 'Candidature supprimée.',
    'ok_relance'     => 'Relance notée. Le compteur de jours repart de cette date.',
    'ok_relance_supprimee' => 'Relance supprimée.',
    'ok_reglages'    => 'Délai de relance enregistré.',

    // Erreurs
    'erreur_formulaire'  => 'Rien n’a été enregistré : corrige les champs signalés.',
    'erreur_obligatoire' => 'Ce champ est obligatoire.',
    'erreur_trop_long'   => '%d caractères au maximum.',
    'erreur_lien'        => 'L’adresse doit commencer par http:// ou https:// et ne pas contenir d’espace.',
    'erreur_date'        => 'Choisis une date valide.',
    'erreur_date_future' => 'La date ne peut pas être dans le futur.',
    'erreur_relance_avant' => 'La relance ne peut pas être antérieure à la date d’envoi.',
    'erreur_choix'       => 'Choisis une valeur dans la liste.',
    'erreur_delai'       => 'Le délai doit être un nombre entier entre 1 et 365.',
    'erreur_introuvable' => 'Cette candidature n’existe pas ou a été supprimée.',
    'erreur_jeton'       => 'La page avait expiré et rien n’a été enregistré. Recommence.',
    'erreur_base_titre'  => 'Base de données inaccessible',
    'erreur_base_aide'   => 'Vérifie que MySQL est démarré dans XAMPP et que le fichier sql/jobtrack.sql a été importé. Le README détaille ces étapes.',
];
