<?php

require_once 'config.php';
require_once 'src/dashboard.php';

$stats = getDashboard($pdo);
$plantes = getStockCritique($pdo);

require_once 'includes/header.php';

?>

<h1>Tableau de bord</h1>

<div class="dashboard">

    <div class="card">
        <h3>Total plantes</h3>
        <p><?= $stats['total_plantes'] ?></p>
    </div>

    <div class="card">
        <h3>Total clients</h3>
        <p><?= $stats['total_clients'] ?></p>
    </div>

    <div class="card">
        <h3>Total commandes</h3>
        <p><?= $stats['total_commandes'] ?></p>
    </div>

    <div class="card">
        <h3>Stock critique</h3>
        <p><?= $stats['stock_critique'] ?></p>
    </div>

    <div class="card">
        <h3>Valeur du stock</h3>
        <p><?= number_format($stats['valeur_stock'], 2, ',', ' ') ?> DH</p>
    </div>

    <div class="card">
        <h3>Chiffre d'affaires</h3>
        <p><?= number_format($stats['chiffre_affaires'], 2, ',', ' ') ?> DH</p>
    </div>

</div>

<h2>Plantes en stock critique</h2>

<table>
    <thead>
        <tr>
            <th>Plante</th>
            <th>Stock</th>
            <th>Seuil d'alerte</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($plantes as $plante): ?>
            <tr class="critique">
                <td><?= htmlspecialchars($plante['nom']) ?></td>
                <td><?= (int) $plante['stock'] ?></td>
                <td><?= (int) $plante['seuil_alerte'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>