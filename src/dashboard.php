<?php

function getDashboard($pdo)
{
    $sql = "SELECT
        (SELECT COUNT(*) FROM Plante) AS total_plantes,
        (SELECT COUNT(*) FROM Client) AS total_clients,
        (SELECT COUNT(*) FROM Commande) AS total_commandes,
        (SELECT COUNT(*) FROM Plante
         WHERE stock <= seuil_alerte) AS stock_critique,
        (SELECT COALESCE(SUM(prix_vente * stock), 0)
         FROM Plante) AS valeur_stock,
        (SELECT COALESCE(SUM(cp.quantite * cp.prix_unitaire), 0)
         FROM Commande_Plante cp
         INNER JOIN Commande c ON cp.commande_id = c.id
         WHERE c.statut = 'livrée') AS chiffre_affaires";

    return $pdo->query($sql)->fetch();
}

function getStockCritique($pdo)
{
    $sql = "SELECT nom, stock, seuil_alerte
            FROM Plante
            WHERE stock <= seuil_alerte
            ORDER BY stock ASC";

    return $pdo->query($sql)->fetchAll();
}