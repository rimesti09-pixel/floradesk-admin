<?php

function getPlantes($pdo, $categorie = "", $recherche = "") {

    $sql = "SELECT Plante.*, Categorie.nom AS categorie
            FROM Plante
            INNER JOIN Categorie
            ON Plante.categorie_id = Categorie.id";

    $conditions = [];
    $params = [];

    if ($categorie !== "") {
        $conditions[] = "Plante.categorie_id = ?";
        $params[] = $categorie;
    }

    if ($recherche !== "") {
        $conditions[] = "Plante.nom LIKE ?";
        $params[] = "%" . $recherche . "%";
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY Plante.nom";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}
function getPlante($pdo, $id) {
    $sql = "SELECT * FROM Plante WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}


function ajouterPlante($pdo, $nom, $prix, $stock, $seuil, $categorie) {
    $sql = "INSERT INTO Plante
            (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prix, $stock, $seuil, $categorie]);
}


function modifierPlante($pdo, $id, $nom, $prix, $stock, $seuil, $categorie) {
    $sql = "UPDATE Plante
            SET nom = ?, prix_vente = ?, stock = ?,
            seuil_alerte = ?, categorie_id = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prix, $stock, $seuil, $categorie, $id]);
}
function supprimerPlante($pdo, $id) {

    try {
        $pdo->beginTransaction();

        $sql = "DELETE FROM Fournisseur_Plante WHERE plante_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $sql = "DELETE FROM Plante WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $pdo->commit();

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}