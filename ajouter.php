<?php

session_start();

require 'config.php';
require 'src/plantes.php';
require 'src/categories.php';
require 'src/validation.php';

$categories = getCategories($pdo);
$erreurs = [];

$nom = $prix = $stock = $seuil = $categorie = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST['nom']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    $seuil = trim($_POST['seuil']);
    $categorie = trim($_POST['categorie']);

    $erreurs = validerPlante($nom, $prix, $stock, $seuil, $categorie, $categories);

    if (empty($erreurs)) {
        ajouterPlante($pdo, $nom, $prix, $stock, $seuil, $categorie);

        $_SESSION['message'] = "Plante ajoutée";

        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
require 'includes/formulaire.php';
require 'includes/footer.php';