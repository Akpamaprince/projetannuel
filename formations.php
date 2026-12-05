<?php

session_start();
require_once __DIR__ . "/config/database.php";

$requete = $pdo->query(
    "SELECT *
     FROM FORMATION
     ORDER BY date_formation ASC"
);

$formations = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Les formations</h1>

    <nav>
        <?php require __DIR__ . "/includes/navigation.php"; ?>
    </nav>

    <?php if (isset($_GET["inscription"])): ?>
        <p>Inscription à la formation réussie ✅</p>
    <?php endif; ?>

    <?php if (($_GET["erreur"] ?? "") === "deja_inscrit"): ?>
        <p>Vous êtes déjà inscrit à cette formation.</p>
    <?php endif; ?>

    <?php if (($_GET["erreur"] ?? "") === "indisponible"): ?>
        <p>Cette formation n’est plus disponible.</p>
    <?php endif; ?>

    <?php if (empty($formations)): ?>

        <p>Aucune formation disponible pour le moment.</p>

    <?php else: ?>

        <?php foreach ($formations as $formation): ?>

            <article>

                <h2><?= htmlspecialchars($formation["titre"]) ?></h2>

                <p>
                    <?= nl2br(htmlspecialchars($formation["description"])) ?>
                </p>

                <p>
                    <strong>Date :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($formation["date_formation"])
                    ) ?>
                </p>

                <p>
                    <strong>Lieu :</strong>
                    <?= htmlspecialchars($formation["lieu"]) ?>
                </p>

                <p>
                    <strong>Prix :</strong>
                    <?= number_format(
                        (float) $formation["prix"],
                        2,
                        ",",
                        " "
                    ) ?> €
                </p>

                <p>
                    <strong>Places disponibles :</strong>
                    <?= (int) $formation["places_disponibles"] ?>
                </p>

                <p>
                    <strong>Statut :</strong>
                    <?= htmlspecialchars($formation["statut"]) ?>
                </p>

                <?php if ((int) $formation["places_disponibles"] > 0): ?>

                    <?php if (isset($_SESSION["id_utilisateur"])): ?>

                        <form method="POST" action="inscrire_formation.php">
                            <input
                                type="hidden"
                                name="id_formation"
                                value="<?= htmlspecialchars(
                                    $formation["id_formation"]
                                ) ?>"
                            >

                            <button type="submit">
                                S’inscrire à cette formation
                            </button>
                        </form>

                    <?php else: ?>

                        <p>
                            <a href="connexion.php">Connectez-vous</a>
                            pour vous inscrire.
                        </p>

                    <?php endif; ?>

                <?php else: ?>

                    <p>Formation complète.</p>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>