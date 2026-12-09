<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $équipeSaisie = htmlspecialchars($_POST['équipe']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' de l\'équipe ' . $équipeSaisie . ' !</p>';
} else {
    $messageAccueil = '';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Exercice</title>
</head>

<body>
    <h1>Rejoindre la compétition</h1>
    <?php echo $messageAccueil; ?>
    <form method="post" action="exercice.php">
        <label for="pseudo">Choisir un pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>
        <label for="équipe">Choisir une équipe :</label>
        <input type="text" id="équipe" name="équipe" required>
        <button type="submit">Valider</button>
    </form>
</body>

</html>
