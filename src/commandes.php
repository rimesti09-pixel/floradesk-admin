<?php

function getCommandes($pdo)
{
    $sql = "SELECT Commande.id, Commande.date,
                   Client.nom AS client,
                   Commande.statut,
                   COALESCE(SUM(Commande_Plante.quantite * Commande_Plante.prix_unitaire), 0) AS total
            FROM Commande
            INNER JOIN Client ON Commande.client_id = Client.id
            LEFT JOIN Commande_Plante ON Commande.id = Commande_Plante.commande_id
            GROUP BY Commande.id, Commande.date, Client.nom, Commande.statut
            ORDER BY Commande.date DESC, Commande.id DESC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}


function getCommande($pdo, $id)
{
    $sql = "SELECT Commande.*, Client.nom AS client,
                   Client.email, Client.telephone, Client.ville
            FROM Commande
            INNER JOIN Client ON Commande.client_id = Client.id
            WHERE Commande.id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}

function getLignesCommande($pdo, $id)
{
    $sql = "SELECT Plante.nom, Commande_Plante.quantite,
                   Commande_Plante.prix_unitaire,
                   quantite * prix_unitaire AS sous_total
            FROM Commande_Plante
            INNER JOIN Plante ON Commande_Plante.plante_id = Plante.id
            WHERE commande_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetchAll();
}

function getTotalCommande($pdo, $id)
{
    $sql = "SELECT COALESCE(SUM(quantite * prix_unitaire), 0)
            FROM Commande_Plante
            WHERE commande_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetchColumn();
}