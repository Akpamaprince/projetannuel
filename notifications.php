<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];

$requete = $pdo->prepare(
    "SELECT *
     FROM NOTIFICATION
     WHERE id_utilisateur = ?
     ORDER BY date_envoi DESC"
);

$requete->execute([$idUtilisateur]);
$notifications = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes notifications - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Mes notifications</h1>

        <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (empty($notifications)): ?>

        <article>
            <p>Vous n’avez aucune notification pour le moment.</p>
        </article>

    <?php else: ?>

        <?php foreach ($notifications as $notification): ?>

            <article>

                <h2>
                    <?= htmlspecialchars($notification["titre"]) ?>
                </h2>

                <p>
                    <?= nl2br(
                        htmlspecialchars($notification["message"])
                    ) ?>
                </p>

                <p>
                    <strong>Date :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($notification["date_envoi"])
                    ) ?>
                </p>

                <p>
                    <strong>Type :</strong>
                    <?= htmlspecialchars(
                        $notification["type_notification"]
                    ) ?>
                </p>

                <p>
                    <strong>État :</strong>
                    <?= (int) $notification["est_lue"] === 1
                        ? "Lue"
                        : "Non lue" ?>
                </p>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>