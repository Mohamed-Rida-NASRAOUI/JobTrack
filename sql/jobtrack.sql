-- JobTrack : création de la base / database creation
-- Peut être importé plusieurs fois sans effacer les données existantes.
-- Can be imported again without erasing existing data.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS jobtrack
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobtrack;

CREATE TABLE IF NOT EXISTS candidatures (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    entreprise       VARCHAR(150) NOT NULL,
    poste            VARCHAR(150) NOT NULL,
    ville            VARCHAR(100) NOT NULL DEFAULT '',
    lien             VARCHAR(2000) NOT NULL DEFAULT '',
    date_envoi       DATE NOT NULL,
    statut           ENUM('envoyee', 'relancee', 'entretien', 'acceptee', 'refusee') NOT NULL DEFAULT 'envoyee',
    contact          VARCHAR(255) NOT NULL DEFAULT '',
    contrat          ENUM('stage', 'alternance', 'job_etudiant') NOT NULL,
    entretien_obtenu TINYINT(1) NOT NULL DEFAULT 0,
    notes            TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS relances (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    candidature_id INT UNSIGNED NOT NULL,
    date_relance   DATE NOT NULL,
    note           VARCHAR(500) NOT NULL DEFAULT '',
    CONSTRAINT fk_relances_candidature FOREIGN KEY (candidature_id)
        REFERENCES candidatures (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reglages (
    cle    VARCHAR(50) NOT NULL PRIMARY KEY,
    valeur VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO reglages (cle, valeur) VALUES ('delai_relance', '10');
