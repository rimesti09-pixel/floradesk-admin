<?php

session_start();

require 'config.php';
require 'src/plantes.php';

$plantes = getPlantes($pdo);

require 'includes/header.php';
?>

<h2>Liste des plantes</h2>

<a href="ajouter.php">Ajouter une plante</a>

<?php if (isset($_SESSION['message'])) { ?>
    <p class="succes">
        <?= htmlspecialchars($_SESSION['message']) ?>
    </p>
    <?php unset($_SESSION['message']); ?>
<?php } ?>

<br><br>

<table>
    <tr>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Prix</th>
        <th>Stock</th>
        <th>Seuil</th>
        <th>Action</th>
    </tr>

    <?php foreach ($plantes as $plante) { ?>

        <tr class="<?= $plante['stock'] <= $plante['seuil_alerte'] ? 'critique' : '' ?>">

            <td><?= htmlspecialchars($plante['nom']) ?></td>
            <td><?= htmlspecialchars($plante['categorie']) ?></td>
            <td><?= htmlspecialchars($plante['prix_vente']) ?> DH</td>
            <td><?= htmlspecialchars($plante['stock']) ?></td>
            <td><?= htmlspecialchars($plante['seuil_alerte']) ?></td>

            <td>
                <a href="modifier.php?id=<?= htmlspecialchars($plante['id']) ?>">
                    Modifier
                </a>
             <form method="POST" action="supprimer.php" 
                     onsubmit="return confirm('Supprimer cette plante ?');">

               <input type="hidden" name="id"
                    value="<?= htmlspecialchars($plante['id']) ?>">

        <button type="submit">Supprimer</button>

             </form>
            </td>

        </tr>

    <?php } ?>

</table>

<?php require 'includes/footer.php'; ?>