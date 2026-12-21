

DROP TABLE IF EXISTS Commande_Plante;
DROP TABLE IF EXISTS Fournisseur_Plante;
DROP TABLE IF EXISTS Commande;
DROP TABLE IF EXISTS Plante;
DROP TABLE IF EXISTS Client;
DROP TABLE IF EXISTS Fournisseur;
DROP TABLE IF EXISTS Categorie;



CREATE TABLE Categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);



CREATE TABLE Fournisseur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL
);



CREATE TABLE Client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);



CREATE TABLE Plante (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix_vente DECIMAL(8,2) NOT NULL CHECK (prix_vente > 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    seuil_alerte INT NOT NULL CHECK (seuil_alerte >= 0),
    categorie_id INT NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES Categorie(id)
    ON DELETE RESTRICT
);



CREATE TABLE Commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'en attente'
    CHECK (statut IN ('en attente', 'livrée', 'annulée')),
    client_id INT NOT NULL,
    FOREIGN KEY (client_id) REFERENCES Client(id)
);



CREATE TABLE Fournisseur_Plante (
    fournisseur_id INT,
    plante_id INT,
    prix_achat DECIMAL(8,2) NOT NULL CHECK (prix_achat > 0),
    PRIMARY KEY (fournisseur_id, plante_id),
    FOREIGN KEY (fournisseur_id) REFERENCES Fournisseur(id),
    FOREIGN KEY (plante_id) REFERENCES Plante(id)
);



CREATE TABLE Commande_Plante (
    commande_id INT,
    plante_id INT,
    quantite INT NOT NULL CHECK (quantite >= 1),
    prix_unitaire DECIMAL(8,2) NOT NULL CHECK (prix_unitaire > 0),
    PRIMARY KEY (commande_id, plante_id),
    FOREIGN KEY (commande_id) REFERENCES Commande(id),
    FOREIGN KEY (plante_id) REFERENCES Plante(id)
);