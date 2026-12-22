<?php

session_start();

require 'config.php';
require 'src/plantes.php';
require 'src/categories.php';
require 'src/validation.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 0) {
    die("ID invalide");
}

$plante = getPlante($pdo, $id);

if (!$plante) {
    die("Plante introuvable");
}

$categories = getCategories($pdo);
$erreurs = [];

$nom = $plante['nom'];
$prix = $plante['prix_vente'];
$stock = $plante['stock'];
$seuil = $plante['seuil_alerte'];
$categorie = $plante['categorie_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST['nom']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    $seuil = trim($_POST['seuil']);
    $categorie = trim($_POST['categorie']);

    $erreurs = validerPlante($nom, $prix, $stock, $seuil, $categorie, $categories);

    if (empty($erreurs)) {
        modifierPlante($pdo, $id, $nom, $prix, $stock, $seuil, $categorie);

        $_SESSION['message'] = "Plante modifiée";

        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
require 'includes/formulaire.php';
require 'includes/footer.php';