<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraDesk Admin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f7f4;
        }

        h1 {
            color: #245c38;
        }

        nav {
            display: flex;
            gap: 20px;
            padding: 15px;
            background: #245c38;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        td, th {
            border: 1px solid gray;
            padding: 10px;
        }

        th {
            background: lightgreen;
        }

        .critique {
            background: lightcoral;
        }

        .erreur {
            color: red;
        }

        .succes {
            color: green;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .card h3 {
            color: #245c38;
        }

        .card p {
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>FloraDesk Admin</h1>

<nav>
    <a href="dashboard.php">Tableau de bord</a>
    <a href="index.php">Plantes</a>
    <a href="commandes.php">Commandes</a>
</nav>
