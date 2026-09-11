<?php

session_start();
require_once __DIR__ . "/config/database.php";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>UpcycleConnect</h1>
    <p>La plateforme de l’upcycling intelligent</p>

    <nav>
    <?php require __DIR__ . "/includes/navigation.php"; ?>
</nav>

    <?php if (isset($_SESSION["id_utilisateur"])): ?>

        <h2>Bienvenue <?= htmlspecialchars($_SESSION["prenom"]) ?> ✅</h2>

        <p>
            Vous êtes connecté en tant que
            <?= htmlspecialchars($_SESSION["prenom"]) ?>
            <?= htmlspecialchars($_SESSION["nom"]) ?>.
        </p>
    <?php else: ?>

        <h2>Bienvenue sur UpcycleConnect</h2>

        <p>
            <a href="connexion.php">Se connecter</a>
            |
            <a href="inscription.php">Créer un compte</a>
        </p>

    <?php endif; ?>

</body>
</html>