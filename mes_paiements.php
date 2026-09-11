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
     FROM PAIEMENT
     WHERE id_utilisateur = ?
     ORDER BY date_paiement DESC"
);

$requete->execute([$idUtilisateur]);
$paiements = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes paiements - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Mes paiements</h1>
    
        <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (empty($paiements)): ?>

        <article>
            <p>Aucun paiement enregistré pour le moment.</p>
        </article>

    <?php else: ?>

        <?php foreach ($paiements as $paiement): ?>

            <article>

                <h2>
                    Paiement
                    #<?= (int) $paiement["Id_PAIEMENT"] ?>
                </h2>

                <p>
                    <strong>Montant :</strong>
                    <?= number_format(
                        (float) $paiement["montant"],
                        2,
                        ",",
                        " "
                    ) ?> €
                </p>

                <p>
                    <strong>Date :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($paiement["date_paiement"])
                    ) ?>
                </p>

                <p>
                    <strong>Moyen de paiement :</strong>
                    <?= htmlspecialchars($paiement["moyen_paiement"]) ?>
                </p>

                <p>
                    <strong>Type :</strong>
                    <?= htmlspecialchars($paiement["type_paiement"]) ?>
                </p>

                <p>
                    <strong>Référence :</strong>
                    <?= htmlspecialchars($paiement["reference_stripe"]) ?>
                </p>

                <p>
                    <strong>Statut :</strong>
                    <?= htmlspecialchars($paiement["statut"]) ?>
                </p>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>