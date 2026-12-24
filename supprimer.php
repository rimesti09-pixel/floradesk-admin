<?php

session_start();

require 'config.php';
require 'src/plantes.php';

// verifier la methode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// verifier id
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['message'] = "ID invalide.";
    header('Location: index.php');
    exit;
}

// supprimer
try {
    supprimerPlante($pdo, $id);

    $_SESSION['message'] = "Plante supprimée avec succès.";

} catch (PDOException $e) {

    if (($e->errorInfo[1] ?? 0) == 1451) {
        $_SESSION['message'] =
            "Impossible de supprimer cette plante : elle a déjà été commandée.";
    } else {
        $_SESSION['message'] = "Erreur lors de la suppression.";
    }
}

// redirection
header('Location: index.php');
exit;