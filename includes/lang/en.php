<?php

return [
    // Navigation
    'menu'          => 'Main menu',
    'menu_tableau'  => 'Dashboard',
    'menu_liste'    => 'Applications',
    'menu_stats'    => 'Statistics',
    'menu_reglages' => 'Settings',
    'menu_ajouter'  => 'Add',

    // Fields
    'entreprise'       => 'Company',
    'poste'            => 'Position',
    'ville'            => 'City',
    'lien'             => 'Offer link',
    'date_envoi'       => 'Date sent',
    'statut'           => 'Status',
    'contact'          => 'Recruiter contact',
    'contact_exemple'  => 'Name, email or phone',
    'contrat'          => 'Contract type',
    'notes'            => 'Notes',
    'entretien_obtenu' => 'Got an interview',
    'derniere_relance' => 'Last follow-up',

    'statut_envoyee'   => 'Sent',
    'statut_relancee'  => 'Followed up',
    'statut_entretien' => 'Interview',
    'statut_acceptee'  => 'Accepted',
    'statut_refusee'   => 'Rejected',

    'contrat_stage'        => 'Internship',
    'contrat_alternance'   => 'Apprenticeship',
    'contrat_job_etudiant' => 'Student job',

    // Actions
    'actions'        => 'Actions',
    'ouvrir'         => 'Open',
    'choisir'        => 'Choose…',
    'enregistrer'    => 'Save',
    'supprimer'      => 'Delete',
    'noter_relance'  => 'Log a follow-up',
    'voir_offre'     => 'View offer',
    'aide_obligatoire' => 'Fields marked * are required.',

    // Dashboard
    'tableau_titre_un'        => '%d application to follow up',
    'tableau_titre_plusieurs' => '%d applications to follow up',
    'tableau_regle_un'        => 'No reply for at least %d day.',
    'tableau_regle_plusieurs' => 'No reply for at least %d days.',
    'tableau_rien_titre'      => 'Nothing to follow up today',
    'tableau_rien_un'         => 'An application appears here after %d day without a reply.',
    'tableau_rien_plusieurs'  => 'An application appears here after %d days without a reply.',
    'changer_delai'           => 'Change the delay',
    'sans_reponse_un'         => '%d day without a reply',
    'sans_reponse_plusieurs'  => '%d days without a reply',

    // List
    'tous_statuts'    => 'All statuses',
    'tous_contrats'   => 'All contracts',
    'filtrer'         => 'Filter',
    'effacer_filtres' => 'Clear filters',
    'liste_vide'      => 'No applications yet.',
    'liste_vide_filtre' => 'No applications match these filters.',
    'ajouter_premiere'  => 'Add an application',
    'resultats_un'        => '%d application',
    'resultats_plusieurs' => '%d applications',

    // Add and edit
    'ajouter_titre'      => 'Add an application',
    'relances'           => 'Follow-ups',
    'relances_aucune'    => 'No follow-ups logged.',
    'relances_terminee'  => 'This application got a final answer: there is nothing left to follow up.',
    'relance_date'       => 'Follow-up date',
    'relance_note'       => 'Note',
    'relance_exemple'    => 'Email sent, phone call…',
    'suppression_titre'  => 'Delete the application',
    'suppression_aide'   => 'The application and its follow-ups will be permanently erased.',
    'confirmer_candidature' => 'Permanently delete this application and its follow-ups?',
    'confirmer_relance'     => 'Delete this follow-up?',

    // Statistics
    'stats_total'      => 'Applications',
    'stats_entretiens' => 'Interviews obtained',
    'stats_taux'       => 'Response rate',
    'stats_taux_aide'  => 'Applications in Interview, Accepted or Rejected, divided by the total.',
    'stats_repartition' => 'Breakdown by status',
    'nombre'           => 'Count',
    'pourcentage'      => '%s%%',

    // Settings and export
    'delai'          => 'Follow-up delay, in days',
    'delai_aide'     => 'An application turns red after this many days without a reply.',
    'export_titre'   => 'Back up the data',
    'export_aide'    => 'Two CSV files, to keep as a backup or open in Excel.',
    'export_candidatures' => 'Export applications',
    'export_relances'     => 'Export follow-ups',
    'export_csv'     => 'Export as CSV',
    'numero'         => 'Number',
    'numero_candidature' => 'Application number',
    'oui'            => 'Yes',
    'non'            => 'No',

    // Messages
    'ok_ajout'       => 'Application added.',
    'ok_modification' => 'Changes saved.',
    'ok_suppression' => 'Application deleted.',
    'ok_relance'     => 'Follow-up logged. The day count restarts from that date.',
    'ok_relance_supprimee' => 'Follow-up deleted.',
    'ok_reglages'    => 'Follow-up delay saved.',

    // Errors
    'erreur_formulaire'  => 'Nothing was saved: fix the highlighted fields.',
    'erreur_obligatoire' => 'This field is required.',
    'erreur_trop_long'   => '%d characters at most.',
    'erreur_lien'        => 'The address must start with http:// or https:// and contain no spaces.',
    'erreur_date'        => 'Choose a valid date.',
    'erreur_date_future' => 'The date cannot be in the future.',
    'erreur_relance_avant' => 'The follow-up cannot be earlier than the date sent.',
    'erreur_choix'       => 'Choose a value from the list.',
    'erreur_delai'       => 'The delay must be a whole number between 1 and 365.',
    'erreur_introuvable' => 'This application does not exist or was deleted.',
    'erreur_jeton'       => 'The page had expired and nothing was saved. Please try again.',
    'erreur_base_titre'  => 'Database unavailable',
    'erreur_base_aide'   => 'Check that MySQL is running in XAMPP and that sql/jobtrack.sql was imported. The README covers these steps.',
];
