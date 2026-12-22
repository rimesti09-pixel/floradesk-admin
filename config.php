<?php

try {
    $pdo = new PDO("mysql:host=db;port=3306;dbname=floradesk;charset=utf8mb4", "root", "root");

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion");
}