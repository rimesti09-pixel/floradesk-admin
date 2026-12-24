<?php

session_start();

require 'config.php';
require 'src/plantes.php';
require 'src/categories.php';

$categorie = filter_input(INPUT_GET, 'categorie', FILTER_VALIDATE_INT);
$categorie = $categorie > 0 ? $categorie : "";

$recherche = $_GET['recherche'] ?? "";
$recherche = is_string($recherche) ? trim($recherche) : "";

$plantes = getPlantes($pdo, $categorie, $recherche);
$categories = getCategories($pdo);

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
<form method="GET">

    <select name="categorie">
        <option value="">Toutes</option>

        <?php foreach ($categories as $cat) { ?>

            <option value="<?= htmlspecialchars($cat['id']) ?>"
                <?= $categorie == $cat['id'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($cat['nom']) ?>

            </option>

        <?php } ?>

    </select>

    <input type="text" name="recherche"
           placeholder="Rechercher une plante"
           value="<?= htmlspecialchars($recherche) ?>">

    <button type="submit">Filtrer</button>

    <a href="index.php">Réinitialiser</a>

</form>

<br>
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