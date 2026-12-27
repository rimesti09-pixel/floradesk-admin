<?php

require_once 'config.php';
require_once 'src/commandes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Identifiant invalide");
}

$commande = getCommande($pdo, $id);

if (!$commande) {
    die("Commande introuvable");
}

$lignes = getLignesCommande($pdo, $id);
$total = getTotalCommande($pdo, $id);

require_once 'includes/header.php';

?>

<h1>Commande N° <?= $id ?></h1>

<p>Client : <?= htmlspecialchars($commande['client']) ?></p>
<p>Email : <?= htmlspecialchars($commande['email']) ?></p>
<p>Téléphone : <?= htmlspecialchars($commande['telephone']) ?></p>
<p>Ville : <?= htmlspecialchars($commande['ville']) ?></p>
<p>Date : <?= htmlspecialchars($commande['date']) ?></p>
<p>Statut : <?= htmlspecialchars($commande['statut']) ?></p>

<table>
    <thead>
        <tr>
            <th>Plante</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Sous-total</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($lignes as $ligne): ?>
            <tr>
                <td><?= htmlspecialchars($ligne['nom']) ?></td>
                <td><?= (int) $ligne['quantite'] ?></td>
                <td><?= number_format($ligne['prix_unitaire'], 2, ',', ' ') ?> DH</td>
                <td><?= number_format($ligne['sous_total'], 2, ',', ' ') ?> DH</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Total : <?= number_format($total, 2, ',', ' ') ?> DH</h2>

<a href="commandes.php">Retour aux commandes</a>

<?php require_once 'includes/footer.php'; ?>