<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$équipes = $pdo->query('SELECT * FROM equipe')->fetchAll();

$lignesTableau = '';

foreach ($équipes as $equipe) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($equipe['nom']) . '</td><td>' . htmlspecialchars($equipe['pays']) . '</td><td>' . $equipe['annee_creation'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
</head>

<body>
    <h1>Liste des équipes</h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Pays</th>
                <th>Année de création</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>

</html>
