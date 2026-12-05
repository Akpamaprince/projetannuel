<?php

session_start();
require_once __DIR__ . "/config/database.php";

$requete = $pdo->query(
    "SELECT PROJET_UPCYCLING.*, UTILISATEUR.prenom, UTILISATEUR.nom
     FROM PROJET_UPCYCLING
     INNER JOIN UTILISATEUR
        ON PROJET_UPCYCLING.id_utilisateur = UTILISATEUR.id_utilisateur
     ORDER BY PROJET_UPCYCLING.date_creation DESC"
);

$projets = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Projets - UpcycleConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Les projets d’upcycling</h1>

    <nav>
        <?php require __DIR__ . "/includes/navigation.php"; ?>
    </nav>

    <?php if (isset($_SESSION["id_utilisateur"])): ?>

        <p>
            <a href="creer_projet.php">Créer un projet</a>
        </p>

    <?php else: ?>

        <p>
            <a href="connexion.php">Connectez-vous</a>
            pour créer un projet.
        </p>

    <?php endif; ?>

    <?php if (empty($projets)): ?>

        <p>Aucun projet disponible pour le moment.</p>

    <?php else: ?>

        <?php foreach ($projets as $projet): ?>

            <article>

                <h2>
                    <?= htmlspecialchars($projet["titre"]) ?>
                </h2>

                <p>
                    <?= nl2br(htmlspecialchars($projet["description"])) ?>
                </p>

                <p>
                    <strong>Créé le :</strong>

                    <?= date(
                        "d/m/Y",
                        strtotime($projet["date_creation"])
                    ) ?>
                </p>

                <p>
                    <strong>Avancement :</strong>

                    <?= htmlspecialchars($projet["etat_avancement"]) ?>
                </p>

                <p>
                    <strong>Créé par :</strong>

                    <?= htmlspecialchars($projet["prenom"]) ?>
                    <?= htmlspecialchars($projet["nom"]) ?>
                </p>

                <?php if (!empty($projet["photo"])): ?>

                    <p>
                        <img
                            src="<?= htmlspecialchars($projet["photo"]) ?>"
                            alt="Photographie du projet"
                            style="max-width: 400px; width: 100%;"
                        >
                    </p>

                <?php endif; ?>

                <?php if (
                    isset($_SESSION["id_utilisateur"]) &&
                    (int) $_SESSION["id_utilisateur"] ===
                    (int) $projet["id_utilisateur"]
                ): ?>

                    <p>
                        <a href="modifier_projet.php?id=<?= (int) $projet["Id_PROJET_UPCYCLING"] ?>">
                            Modifier ce projet
                        </a>
                    </p>

                    <form
                        method="POST"
                        action="supprimer_projet.php"
                        onsubmit="return confirm('Supprimer définitivement ce projet ?');"
                    >
                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $projet["Id_PROJET_UPCYCLING"] ?>"
                        >

                        <button type="submit">
                            Supprimer ce projet
                        </button>
                    </form>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>