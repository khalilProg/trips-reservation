-- Fictional local data. Existing records are preserved.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    type VARCHAR(30) NOT NULL,
    classe VARCHAR(50) NOT NULL,
    reset_code VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS bus (
    matricule VARCHAR(50) PRIMARY KEY,
    nom_chauffeur VARCHAR(100) NOT NULL,
    depart VARCHAR(100) NOT NULL,
    nbr_place INT UNSIGNED NOT NULL,
    destination VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    mail VARCHAR(180) NOT NULL,
    tel VARCHAR(25) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    commentaire TEXT,
    date DATETIME NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    FOREIGN KEY (matricule) REFERENCES bus (matricule)
);

CREATE TABLE IF NOT EXISTS theme (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS portfolio (
    id_volontaire INT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    langue VARCHAR(100) NOT NULL,
    specialite VARCHAR(100) NOT NULL,
    biographie TEXT NOT NULL
);

START TRANSACTION;

INSERT INTO users (nom, prenom, email, mdp, type, classe)
VALUES
    ('Démo', 'Amira', 'voyageur@example.test', '$2y$12$MU5IukYI9g9fbXE91RCcUui.rZjY9yudMTkdxemN0Lf756WfGBI4W', 'user', 'Démo'),
    ('Démo', 'Sami', 'admin@example.test', '$2y$12$o3pymfBcvUOltZrLCBvpoO4Ht9S0Yx0CoNcn4ew7oJGC/gmcRCj7C', 'admin', 'Démo')
ON DUPLICATE KEY UPDATE email = users.email;

INSERT INTO bus (matricule, nom_chauffeur, depart, nbr_place, destination)
VALUES
    ('DEMO-01', 'Nour Démo', '07:30', 32, 'Tozeur'),
    ('DEMO-02', 'Yassine Démo', '06:45', 28, 'Djerba'),
    ('DEMO-03', 'Leïla Démo', '09:00', 24, 'El Jem'),
    ('DEMO-04', 'Malek Démo', '10:15', 20, 'Carthage')
ON DUPLICATE KEY UPDATE matricule = bus.matricule;

INSERT INTO reservation (nom, prenom, mail, tel, destination, commentaire, date, matricule)
SELECT 'Démo', sample.prenom, sample.mail, '00000000', bus.destination,
       'Réservation de démonstration', CURRENT_TIMESTAMP - INTERVAL sample.days_ago DAY, bus.matricule
FROM (
    SELECT 'Amira' AS prenom, 'booking-amira@example.test' AS mail, 'DEMO-01' AS matricule, 3 AS days_ago
    UNION ALL SELECT 'Sami', 'booking-sami@example.test', 'DEMO-01', 2
    UNION ALL SELECT 'Nour', 'booking-nour@example.test', 'DEMO-02', 1
    UNION ALL SELECT 'Leïla', 'booking-leila@example.test', 'DEMO-03', 1
) AS sample
JOIN bus ON bus.matricule = sample.matricule
WHERE NOT EXISTS (SELECT 1 FROM reservation WHERE reservation.mail = sample.mail);

COMMIT;
