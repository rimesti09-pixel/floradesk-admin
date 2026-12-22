<?php

function getPlantes($pdo) {

    $sql = "SELECT Plante.*, Categorie.nom AS categorie
            FROM Plante
            INNER JOIN Categorie
            ON Plante.categorie_id = Categorie.id
            ORDER BY Plante.nom";

    $resultat = $pdo->query($sql);

    return $resultat->fetchAll();
}
function getPlante($pdo, $id) {
    $sql = "SELECT * FROM Plante WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}

// ajouter
function ajouterPlante($pdo, $nom, $prix, $stock, $seuil, $categorie) {
    $sql = "INSERT INTO Plante
            (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prix, $stock, $seuil, $categorie]);
}

// modifier
function modifierPlante($pdo, $id, $nom, $prix, $stock, $seuil, $categorie) {
    $sql = "UPDATE Plante
            SET nom = ?, prix_vente = ?, stock = ?,
            seuil_alerte = ?, categorie_id = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prix, $stock, $seuil, $categorie, $id]);
}