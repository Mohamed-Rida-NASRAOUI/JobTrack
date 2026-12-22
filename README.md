# JobTrack

[Français](#français) · [English](#english)

## Français

JobTrack est une application web locale pour suivre ses candidatures (stage, alternance, job étudiant) et savoir quand relancer. Il n'y a ni compte ni connexion : les données restent sur ton PC.

### Fonctions

- Tableau de bord des candidatures à relancer, en rouge
- Ajout, modification, suppression et filtres par statut et par contrat
- Historique des relances
- Statistiques : candidatures, entretiens, taux de réponse
- Export CSV, lisible dans Excel
- Interface en français et en anglais

### Aperçu

Les candidatures affichées sont fictives.

![Tableau de bord avec trois candidatures à relancer, en rouge](captures/tableau-de-bord.png)

![Liste des candidatures avec les filtres par statut et par contrat](captures/candidatures.png)

![Fiche d'une candidature avec l'historique des relances](captures/fiche.png)

![Statistiques et répartition par statut](captures/statistiques.png)

### Installation avec XAMPP (Windows)

1. Installe [XAMPP](https://www.apachefriends.org/fr/index.html), avec PHP 8.0 ou plus récent.
2. Sur la page GitHub du projet, clique sur **Code**, puis **Download ZIP**.
3. Décompresse le fichier dans `C:\xampp\htdocs` et renomme le dossier obtenu en `jobtrack`. Le fichier `C:\xampp\htdocs\jobtrack\index.php` doit exister.
4. Ouvre **XAMPP Control Panel** et clique sur **Start** pour **Apache** et pour **MySQL**.
5. Ouvre <http://localhost/phpmyadmin>, va dans l'onglet **Importer**, choisis `C:\xampp\htdocs\jobtrack\sql\jobtrack.sql`, puis lance l'import. La base `jobtrack` est créée toute seule.
6. Ouvre <http://localhost/jobtrack>.

Les fois suivantes, il suffit de démarrer Apache et MySQL, puis d'ouvrir cette dernière adresse.

### En cas de problème

- **« Base de données inaccessible »** : vérifie que MySQL est démarré et que l'étape 5 a été faite.
- **MySQL utilise un mot de passe ou un autre port** : crée le fichier `includes/config.local.php` avec seulement ce qui change :

  ```php
  <?php
  return ['port' => 3307, 'mot_de_passe' => 'ton mot de passe'];
  ```

  Les autres noms possibles sont dans `includes/config.php`. Git ignore ce fichier.
- **Apache ou MySQL ne démarre pas** : un autre logiciel, comme WAMP, occupe sûrement le même port. Ferme-le.

### Règles de calcul

- Une candidature Envoyée ou Relancée passe en rouge dès 10 jours sans réponse, comptés depuis l'envoi ou la dernière relance. Le délai se change dans les réglages.
- Noter une relance fait passer une candidature Envoyée à Relancée.
- Taux de réponse : candidatures en Entretien, Acceptée ou Refusée, divisées par le total.
- « Entretien obtenu » reste coché après un refus ou une acceptation, pour que les statistiques gardent cet entretien.

### Sauvegarde

Les deux exports CSV des réglages gardent une copie lisible des données. JobTrack ne sait pas les réimporter : pour une sauvegarde à restaurer, utilise **Exporter** sur la base `jobtrack` dans phpMyAdmin. Dans le CSV, une apostrophe est ajoutée devant les textes qui commencent par `=`, `+`, `-` ou `@`, sinon Excel les prendrait pour des formules.

## English

JobTrack is a local web app to track job applications (internship, apprenticeship, student job) and know when to follow up. There are no accounts and no login: the data stays on your computer.

### Features

- Dashboard of applications to follow up, in red
- Add, edit, delete, and filter by status and contract type
- Follow-up history
- Statistics: applications, interviews, response rate
- CSV export that opens in Excel
- French and English interface (French by default, use the FR/EN button)

### Preview

The applications shown are made up.

![Dashboard with three applications to follow up, in red](captures/dashboard-en.png)

### Setup with XAMPP (Windows)

1. Install [XAMPP](https://www.apachefriends.org/) with PHP 8.0 or later.
2. On the project's GitHub page, click **Code**, then **Download ZIP**.
3. Extract the file into `C:\xampp\htdocs` and rename the resulting folder to `jobtrack`. The file `C:\xampp\htdocs\jobtrack\index.php` must exist.
4. Open the **XAMPP Control Panel** and click **Start** for **Apache** and **MySQL**.
5. Open <http://localhost/phpmyadmin>, go to the **Import** tab, choose `C:\xampp\htdocs\jobtrack\sql\jobtrack.sql`, and run the import. It creates the `jobtrack` database for you.
6. Open <http://localhost/jobtrack>.

From then on, just start Apache and MySQL and open that last address.

### Troubleshooting

- **"Database unavailable"**: check that MySQL is running and that step 5 was done.
- **MySQL uses a password or another port**: create `includes/config.local.php` with only what changes:

  ```php
  <?php
  return ['port' => 3307, 'mot_de_passe' => 'your password'];
  ```

  The other names are in `includes/config.php`. Git ignores this file.
- **Apache or MySQL does not start**: another program, such as WAMP, is probably using the same port. Close it.

### How things are counted

- A Sent or Followed up application turns red once it reaches 10 days without a reply, counted from the date sent or the last follow-up. The delay can be changed in the settings.
- Logging a follow-up moves a Sent application to Followed up.
- Response rate: applications in Interview, Accepted or Rejected, divided by the total.
- "Got an interview" stays checked after a rejection or an acceptance, so the statistics keep that interview.

### Backup

The two CSV exports in the settings keep a readable copy of the data. JobTrack cannot import them back: for a backup you can restore, use **Export** on the `jobtrack` database in phpMyAdmin. In the CSV, an apostrophe is added before text starting with `=`, `+`, `-` or `@`, otherwise Excel would read it as a formula.
