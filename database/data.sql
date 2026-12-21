-- 1. Insertion des categories
INSERT INTO Categorie (nom) VALUES
('Plantes ornementales'),
('Plantes aromatiques'),
('Arbres fruitiers'),
('Succulentes'),
('Plantes aquatiques');

-- 2. Insertion des fournisseurs
INSERT INTO Fournisseur (nom, ville, telephone) VALUES
('Green Maroc', 'Safi', '0612345678'),
('Jardin Atlas', 'Marrakech', '0623456789'),
('Flora Nature', 'Agadir', '0634567890'),
('Pepiniere du Nord', 'Tanger', '0645678901');

-- 3. Insertion des clients
INSERT INTO Client (nom, ville, telephone, email) VALUES
('Sara Amine', 'Safi', '0600000001', 'sara@example.com'),
('Youssef Ali', 'Casablanca', '0600000002', 'youssef@example.com'),
('Salma Karim', 'Marrakech', '0600000003', 'salma@example.com'),
('Omar Hassan', 'Safi', '0600000004', 'omar@example.com'),
('Imane Said', 'Rabat', '0600000005', 'imane@example.com'),
('Amine Khalid', 'Agadir', '0600000006', 'amine@example.com'),
('Hajar Nabil', 'Tanger', '0600000007', 'hajar@example.com'),
('Nour Ahmed', 'Safi', '0600000008', 'nour@example.com');

-- 4. Insertion des plantes
INSERT INTO Plante
(nom, prix_vente, stock, seuil_alerte, categorie_id) VALUES
('Rose', 50.00, 20, 5, 1),
('Jasmin', 45.00, 3, 5, 1),
('Tulipe', 35.00, 15, 5, 1),
('Orchidee', 120.00, 2, 4, 1),
('Menthe', 15.00, 40, 10, 2),
('Basilic', 20.00, 8, 5, 2),
('Romarin', 25.00, 4, 5, 2),
('Thym', 18.00, 25, 5, 2),
('Citronnier', 150.00, 10, 3, 3),
('Oranger', 180.00, 6, 3, 3),
('Olivier', 200.00, 2, 3, 3),
('Figuier', 130.00, 12, 4, 3),
('Aloe Vera', 60.00, 30, 5, 4),
('Cactus', 40.00, 5, 5, 4),
('Echeveria', 55.00, 0, 3, 4);

-- 5. Insertion des commandes
INSERT INTO Commande (date, statut, client_id) VALUES
('2026-12-01', 'livrée', 1),
('2026-12-02', 'livrée', 2),
('2026-12-03', 'en attente', 3),
('2026-12-04', 'livrée', 4),
('2026-12-05', 'annulée', 5),
('2026-12-06', 'livrée', 6),
('2026-12-07', 'en attente', 7),
('2026-12-08', 'livrée', 1),
('2026-12-09', 'livrée', 2),
('2026-12-10', 'en attente', 4);

-- 6. Association fournisseurs et plantes
INSERT INTO Fournisseur_Plante
(fournisseur_id, plante_id, prix_achat) VALUES
(1, 1, 25.00),
(2, 1, 30.00),
(1, 2, 20.00),
(1, 3, 18.00),
(2, 4, 80.00),
(2, 5, 7.00),
(3, 5, 9.00),
(2, 6, 10.00),
(3, 7, 12.00),
(3, 8, 8.00),
(3, 9, 90.00),
(4, 9, 100.00),
(3, 10, 110.00),
(4, 11, 120.00),
(4, 12, 75.00),
(4, 13, 30.00),
(1, 14, 20.00),
(4, 15, 25.00);

-- 7. Details des commandes
INSERT INTO Commande_Plante
(commande_id, plante_id, quantite, prix_unitaire) VALUES
(1, 1, 5, 50.00),
(1, 5, 10, 15.00),
(2, 9, 2, 150.00),
(2, 6, 4, 20.00),
(3, 2, 3, 45.00),
(3, 7, 2, 25.00),
(4, 3, 6, 35.00),
(4, 5, 8, 15.00),
(5, 4, 1, 120.00),
(6, 10, 3, 180.00),
(6, 13, 4, 60.00),
(7, 11, 1, 200.00),
(8, 1, 10, 50.00),
(8, 8, 5, 18.00),
(9, 12, 2, 130.00),
(9, 5, 12, 15.00),
(10, 14, 3, 40.00);