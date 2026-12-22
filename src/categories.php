<?php

function getCategories($pdo) {
    $sql = "SELECT * FROM Categorie ORDER BY nom";
    $resultat = $pdo->query($sql);

    return $resultat->fetchAll();
}