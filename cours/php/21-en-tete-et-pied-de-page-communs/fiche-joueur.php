<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}
?>
<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}

$titrePage = 'Fiche joueur';
include 'entete.php';
?>



<body>
    <h1>Compétition e-sport</h1>
    <p><?php echo $message; ?></p>
    <ul>
        <li><a href="fiche-joueur.php?pseudo=Nyx">Nyx</a></li>
        <li><a href="fiche-joueur.php?pseudo=Ashen">Ashen</a></li>
        <li><a href="fiche-joueur.php?pseudo=Serpent">Serpent</a></li>
    </ul>
</body>
<h1>Fiche du joueur</h1>
<p><?php echo $message; ?></p>
<?php include 'pied.php'; ?>

</html>
