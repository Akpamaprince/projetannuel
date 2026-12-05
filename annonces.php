<?php

session_start();
require_once __DIR__ . "/config/database.php";

$requete = $pdo->query(
    "SELECT ANNONCE.*, UTILISATEUR.prenom, UTILISATEUR.nom
     FROM ANNONCE
     INNER JOIN UTILISATEUR
        ON ANNONCE.id_utilisateur = UTILISATEUR.id_utilisateur
     ORDER BY ANNONCE.date_publication DESC"
);

$annonces = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annonces - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Les annonces</h1>
<?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (isset($_SESSION["id_utilisateur"])): ?>

        <p><a href="creer_annonce.php">Publier une annonce</a></p>

    <?php else: ?>

        <p>
            <a href="connexion.php">Connectez-vous</a>
            pour publier une annonce.
        </p>

    <?php endif; ?>

    <?php if (empty($annonces)): ?>

        <p>Aucune annonce disponible pour le moment.</p>

    <?php else: ?>

        <?php foreach ($annonces as $annonce): ?>

            <article>

                <h2><?= htmlspecialchars($annonce["titre"]) ?></h2>

                <p>
                    <?= nl2br(htmlspecialchars($annonce["description"])) ?>
                </p>

                <p>
                    Prix :
                    <?= number_format((float) $annonce["prix"], 2, ",", " ") ?> €
                </p>

                <p>
                    Type :
                    <?= htmlspecialchars($annonce["type_annonce"]) ?>
                </p>

                <p>
                    Publiée par :
                    <?= htmlspecialchars($annonce["prenom"]) ?>
                    <?= htmlspecialchars($annonce["nom"]) ?>
                </p>

                <?php if (
                    isset($_SESSION["id_utilisateur"]) &&
                    (int) $_SESSION["id_utilisateur"] ===
                    (int) $annonce["id_utilisateur"]
                ): ?>

                    <p>
                        <a href="modifier_annonce.php?id=<?= (int) $annonce["Id_ANNONCE"] ?>">
                            Modifier cette annonce
                        </a>
                    </p>

                    <form
                        method="POST"
                        action="supprimer_annonce.php"
                        onsubmit="return confirm('Supprimer définitivement cette annonce ?');"
                    >
                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $annonce["Id_ANNONCE"] ?>"
                        >

                        <button type="submit">
                            Supprimer cette annonce
                        </button>
                    </form>

                <?php endif; ?>

                <hr>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>