<?php

session_start();

require 'config.php';
require 'src/plantes.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['message'] = "ID invalide.";
    header('Location: index.php');
    exit;
}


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

header('Location: index.php');
exit;