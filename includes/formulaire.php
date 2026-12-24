<?php
foreach ($erreurs as $erreur) {
    echo "<p class='erreur'>" . htmlspecialchars($erreur) . "</p>";
}
?>

<form method="post">

    Nom :
    <input name="nom" value="<?php echo htmlspecialchars($nom); ?>">
    <br><br>

    Prix :
    <input name="prix" value="<?php echo htmlspecialchars($prix); ?>">
    <br><br>

    Stock :
    <input name="stock" value="<?php echo htmlspecialchars($stock); ?>">
    <br><br>

    Seuil :
    <input name="seuil" value="<?php echo htmlspecialchars($seuil); ?>">
    <br><br>

    Catégorie :
    <select name="categorie">
        <option value="">Choisir</option>

        <?php foreach ($categories as $cat) { ?>

            <option value="<?php echo htmlspecialchars($cat['id']); ?>"
                <?php
                if ($categorie == $cat['id']) {
                    echo "selected";
                }
                ?>
            >
                <?php echo htmlspecialchars($cat['nom']); ?>
            </option>

        <?php } ?>
    </select>

    <?php if (isset($id)) { ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
    <?php } ?>

    <br><br>

    <button type="submit">Enregistrer</button>
    <a href="index.php">Retour</a>

</form>