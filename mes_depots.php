<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];

$requete = $pdo->prepare(
    "SELECT
        DEPOT.*,
        OBJET.nom AS nom_objet,
        CONTENEUR.localisation
     FROM DEPOT
     INNER JOIN OBJET
        ON DEPOT.Id_OBJET = OBJET.Id_OBJET
     INNER JOIN CONTENEUR
        ON DEPOT.id_conteneur = CONTENEUR.id_conteneur
     WHERE DEPOT.id_utilisateur = ?
     ORDER BY DEPOT.date_demande DESC"
);

$requete->execute([$idUtilisateur]);
$depots = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes dépôts - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Mes demandes de dépôt</h1>
        <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (empty($depots)): ?>

        <article>
            <p>Vous n’avez encore effectué aucune demande.</p>
        </article>

    <?php else: ?>

        <?php foreach ($depots as $depot): ?>

            <article>

                <h2>
                    Dépôt de :
                    <?= htmlspecialchars($depot["nom_objet"]) ?>
                </h2>

                <p>
                    <strong>Numéro :</strong>
                    <?= htmlspecialchars($depot["id_depot"]) ?>
                </p>

                <p>
                    <strong>Conteneur :</strong>
                    <?= htmlspecialchars($depot["localisation"]) ?>
                </p>

                <p>
                    <strong>Date de la demande :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($depot["date_demande"])
                    ) ?>
                </p>

                <p>
                    <strong>Statut :</strong>
                    <?= htmlspecialchars($depot["statut"]) ?>
                </p>

                <?php if ($depot["statut"] === "valide"): ?>

                    <p>
                        <strong>Code d’ouverture :</strong>
                        <?= htmlspecialchars($depot["code_ouverture"]) ?>
                    </p>

                    <p>
                        <strong>Code-barres :</strong>
                        <?= htmlspecialchars($depot["code_barres"]) ?>
                    </p>

                <?php else: ?>

                    <p>
                        Le code d’ouverture sera affiché après la validation
                        de votre demande.
                    </p>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>