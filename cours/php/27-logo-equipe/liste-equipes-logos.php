<?php
define('DOSSIER_LOGOS', '../../assets/images/logos/');

try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$equipes = $pdo->query('SELECT id_equipe, nom, logo FROM equipe ORDER BY nom')->fetchAll();

$optionsEquipes = '';
foreach ($equipes as $equipe) {
    $optionsEquipes .= '<option value="' . $equipe['id_equipe'] . '">' . htmlspecialchars($equipe['nom']) . '</option>';
}
$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idEquipe = trim($_POST['id_equipe'] ?? '');

    if ($idEquipe === '') {
        $messageErreur = 'Veuillez sélectionner une équipe.';
    } else {
        try {
            $requete = $pdo->prepare('SELECT nom, logo FROM equipe WHERE id_equipe = :id_equipe');
            $requete->execute(['id_equipe' => $idEquipe]);
            $equipe = $requete->fetch();

            if ($equipe) {
                $nomEquipe = htmlspecialchars($equipe['nom']);
                $logoEquipe = DOSSIER_LOGOS . htmlspecialchars($equipe['logo']);
            } else {
                $messageErreur = 'Équipe non trouvée.';
            }
        } catch (PDOException $exception) {
            $messageErreur = 'Erreur lors de la récupération de l\'équipe.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes et logos</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Liste des équipes et logos</h1>
    <?php if ($messageErreur !== '') : ?>
        <p><?php echo htmlspecialchars($messageErreur); ?></p>
    <?php endif; ?>
    <form method="post" action="liste-equipes-logos.php">
        <label for="id_equipe">Équipe :</label>
        <select id="id_equipe" name="id_equipe" required>
            <option value="">— Choisir une équipe —</option>
            <?php echo $optionsEquipes; ?>
        </select>
        <button type="submit">Afficher le logo</button>
    </form>

    <?php if (isset($nomEquipe) && isset($logoEquipe)) : ?>
        <h2><?php echo $nomEquipe; ?></h2>
        <img src="<?php echo $logoEquipe; ?>" alt="Logo de <?php echo $nomEquipe; ?>" style="max-width: 200px;">
    <?php endif; ?>
</body>
