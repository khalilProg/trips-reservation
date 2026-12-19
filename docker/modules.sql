-- Optional local schema used by the original shop, library, guides and donations.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS produit (
    Id_produit INT AUTO_INCREMENT PRIMARY KEY, Nom_Produit VARCHAR(180) NOT NULL UNIQUE,
    Prix DECIMAL(10,2) NOT NULL DEFAULT 0, Qte INT NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS panier_items (
    id_panier INT AUTO_INCREMENT PRIMARY KEY, total_cost DECIMAL(10,2) NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS commande (
    Id_commande INT AUTO_INCREMENT PRIMARY KEY, Adresse_client VARCHAR(255),
    Tel_client VARCHAR(24), Nom_client VARCHAR(100), Prenom_client VARCHAR(100), id_panier INT
);
CREATE TABLE IF NOT EXISTS ligne_commande (
    id_ligne INT AUTO_INCREMENT PRIMARY KEY, Id_Commande INT, id_panier INT, Quantite INT
);
CREATE TABLE IF NOT EXISTS reclamation (
    Id_reclamation INT AUTO_INCREMENT PRIMARY KEY, Id_commande INT, Commentaire TEXT,
    Nom VARCHAR(100), Prenom VARCHAR(100), Email VARCHAR(180), Tel VARCHAR(24)
);
CREATE TABLE IF NOT EXISTS articles (
    Id_article INT AUTO_INCREMENT PRIMARY KEY, Titre_article VARCHAR(180) NOT NULL,
    Description_article TEXT NOT NULL, Image_article VARCHAR(255), bibliographie TEXT,
    id INT NOT NULL, date_crt DATETIME DEFAULT CURRENT_TIMESTAMP, date_maj DATETIME NULL,
    archivage TINYINT NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS feed_back (
    id_feed_back INT AUTO_INCREMENT PRIMARY KEY, Id_article INT NOT NULL, commentaire TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS volontaire (
    id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100), prenom VARCHAR(100),
    numero VARCHAR(24), exp TEXT, email VARCHAR(180), etat VARCHAR(30) DEFAULT 'en attente'
);
CREATE TABLE IF NOT EXISTS rating (
    id_v INT NOT NULL, id_u INT NOT NULL, rate INT NOT NULL, PRIMARY KEY (id_v, id_u)
);
CREATE TABLE IF NOT EXISTS donation (
    id_donation INT AUTO_INCREMENT PRIMARY KEY, donor_name VARCHAR(180), donor_email VARCHAR(180),
    donation_amount DECIMAL(10,2) NOT NULL, message TEXT, donation_date DATE
);
CREATE TABLE IF NOT EXISTS donation_management (
    id INT AUTO_INCREMENT PRIMARY KEY, id_donation INT, admin_name VARCHAR(180),
    donor_name VARCHAR(180), distribution_date DATE, donation_amount DECIMAL(10,2),
    allocated_percentage DECIMAL(5,2)
);

INSERT INTO produit (Nom_Produit, Prix, Qte)
VALUES ('Carnet de voyage', 12.00, 16), ('Chéchia', 20.00, 12)
ON DUPLICATE KEY UPDATE Nom_Produit = produit.Nom_Produit;

INSERT INTO theme (titre, description, image)
SELECT 'Patrimoine tunisien', 'Des repères pour découvrir les sites antiques de Tunisie.', 'images/carthage.jpg'
WHERE NOT EXISTS (SELECT 1 FROM theme WHERE titre = 'Patrimoine tunisien');

INSERT INTO articles (Titre_article, Description_article, Image_article, bibliographie, id)
SELECT 'Carthage et le golfe de Tunis', 'Le site de Carthage réunit des vestiges puniques et romains au bord de la Méditerranée.',
       'carthage.jpg', '', id
FROM theme
WHERE titre = 'Patrimoine tunisien'
  AND NOT EXISTS (SELECT 1 FROM articles WHERE Titre_article = 'Carthage et le golfe de Tunis')
LIMIT 1;

INSERT INTO volontaire (nom, prenom, numero, exp, email, etat)
SELECT 'Démo', 'Leïla', '00000000', 'Visites culturelles du nord de la Tunisie.', 'guide-leila@example.test', '1'
WHERE NOT EXISTS (SELECT 1 FROM volontaire WHERE email = 'guide-leila@example.test');

INSERT INTO portfolio (id_volontaire, nom, prenom, photo, langue, specialite, biographie)
SELECT id, nom, prenom, 'leila1.jpg', 'Français, arabe', 'Patrimoine du Nord',
       'Leïla accompagne les voyageurs de la médina de Tunis aux vestiges de Carthage.'
FROM volontaire v
WHERE v.email = 'guide-leila@example.test'
  AND NOT EXISTS (SELECT 1 FROM portfolio p WHERE p.id_volontaire = v.id)
LIMIT 1;
