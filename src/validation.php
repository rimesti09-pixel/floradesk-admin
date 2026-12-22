<?php

function validerPlante($nom, $prix, $stock, $seuil, $categorie, $categories) {
    $erreurs = [];

    if ($nom == "") {
        $erreurs[] = "Le nom est obligatoire";
    }

    if (!is_numeric($prix) || $prix <= 0) {
        $erreurs[] = "Le prix doit être positif";
    }

    if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $erreurs[] = "Le stock doit être un entier positif ou nul";
    }

    if (filter_var($seuil, FILTER_VALIDATE_INT) === false || $seuil < 0) {
        $erreurs[] = "Le seuil doit être un entier positif ou nul";
    }

    if (!in_array($categorie, array_column($categories, 'id'))) {
        $erreurs[] = "Catégorie invalide";
    }

    return $erreurs;
}