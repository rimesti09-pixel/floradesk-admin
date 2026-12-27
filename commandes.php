<?php

require_once 'config.php';
require_once 'src/commandes.php';

$commandes = getCommandes($pdo);

require_once 'includes/header.php';
?>

<h2>Liste des commandes</h2>

<table>
    <tr>
        <th>Numéro</th>
        <th>Date</th>
        <th>Client</th>
        <th>Statut</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php foreach ($commandes as $commande) { ?>

        <tr>
            <td><?= (int) $commande['id'] ?></td>
            <td><?= htmlspecialchars($commande['date']) ?></td>
            <td><?= htmlspecialchars($commande['client']) ?></td>
            <td><?= htmlspecialchars($commande['statut']) ?></td>
            <td><?= number_format($commande['total'], 2, ',', ' ') ?> DH</td>
            <td>
                <a href="detail_commande.php?id=<?= (int) $commande['id'] ?>">
                    Détail
                </a>
            </td>
        </tr>

    <?php } ?>

</table>

<?php require_once 'includes/footer.php'; ?>