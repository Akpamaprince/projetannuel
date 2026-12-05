<?php

session_start();
require_once __DIR__ . "/config/database.php";

$requete = $pdo->query(
    "SELECT *
     FROM EVENEMENT
     ORDER BY date_evenement ASC"
);

$evenements = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Les événements</h1>

    <nav>
        <?php require __DIR__ . "/includes/navigation.php"; ?>
    </nav>

    <?php if (isset($_GET["participation"])): ?>
        <p>Participation à l’événement enregistrée ✅</p>
    <?php endif; ?>

    <?php if (($_GET["erreur"] ?? "") === "deja_inscrit"): ?>
        <p>Vous participez déjà à cet événement.</p>
    <?php endif; ?>

    <?php if (($_GET["erreur"] ?? "") === "indisponible"): ?>
        <p>Cet événement n’est plus disponible.</p>
    <?php endif; ?>

    <?php if (empty($evenements)): ?>

        <p>Aucun événement disponible pour le moment.</p>

    <?php else: ?>

        <?php foreach ($evenements as $evenement): ?>

            <article>

                <h2><?= htmlspecialchars($evenement["titre"]) ?></h2>

                <p>
                    <?= nl2br(htmlspecialchars($evenement["description"])) ?>
                </p>

                <p>
                    <strong>Date :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($evenement["date_evenement"])
                    ) ?>
                </p>

                <p>
                    <strong>Lieu :</strong>
                    <?= htmlspecialchars($evenement["lieu"]) ?>
                </p>

                <p>
                    <strong>Prix :</strong>
                    <?= number_format(
                        (float) $evenement["prix"],
                        2,
                        ",",
                        " "
                    ) ?> €
                </p>

                <p>
                    <strong>Places disponibles :</strong>
                    <?= (int) $evenement["places_disponibles"] ?>
                </p>

                <p>
                    <strong>Statut :</strong>
                    <?= htmlspecialchars($evenement["statut"]) ?>
                </p>

                <?php if ((int) $evenement["places_disponibles"] > 0): ?>

                    <?php if (isset($_SESSION["id_utilisateur"])): ?>

                        <form method="POST" action="participer_evenement.php">
                            <input
                                type="hidden"
                                name="id_evenement"
                                value="<?= (int) $evenement["Id_EVENEMENT"] ?>"
                            >

                            <button type="submit">
                                Participer à cet événement
                            </button>
                        </form>

                    <?php else: ?>

                        <p>
                            <a href="connexion.php">Connectez-vous</a>
                            pour participer.
                        </p>

                    <?php endif; ?>

                <?php else: ?>

                    <p>Événement complet.</p>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>