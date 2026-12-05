<?php

session_start();
require_once __DIR__ . "/config/database.php";

$requete = $pdo->query(
    "SELECT
        CONSEIL.*,
        UTILISATEUR.prenom,
        UTILISATEUR.nom
     FROM CONSEIL
     INNER JOIN UTILISATEUR
        ON CONSEIL.id_utilisateur = UTILISATEUR.id_utilisateur
     WHERE CONSEIL.statut = 'publie'
     ORDER BY CONSEIL.date_publication DESC"
);

$conseils = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conseils - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Conseils d’upcycling</h1>

    <nav>
        <?php require __DIR__ . "/includes/navigation.php"; ?>

        <?php if (isset($_SESSION["id_utilisateur"])): ?>
        <?php endif; ?>
    </nav>

    <?php if (empty($conseils)): ?>

        <article>
            <p>Aucun conseil publié pour le moment.</p>
        </article>

    <?php else: ?>

        <?php foreach ($conseils as $conseil): ?>

            <article>

                <h2><?= htmlspecialchars($conseil["titre"]) ?></h2>

                <p>
                    <?= nl2br(htmlspecialchars($conseil["contenu"])) ?>
                </p>

                <p>
                    <strong>Publié le :</strong>
                    <?= date(
                        "d/m/Y",
                        strtotime($conseil["date_publication"])
                    ) ?>
                </p>

                <p>
                    <strong>Auteur :</strong>
                    <?= htmlspecialchars($conseil["prenom"]) ?>
                    <?= htmlspecialchars($conseil["nom"]) ?>
                </p>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>