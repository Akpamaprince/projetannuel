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
        id_utilisateur,
        nom,
        prenom,
        email,
        telephone,
        adresse_,
        role,
        date_inscription
     FROM UTILISATEUR
     WHERE id_utilisateur = ?"
);

$requete->execute([$idUtilisateur]);
$utilisateur = $requete->fetch();

if (!$utilisateur) {
    session_destroy();
    header("Location: connexion.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Mon profil - UpcycleConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Mon profil</h1>

    <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (($_GET["modification"] ?? "") === "reussie"): ?>
        <p>Votre profil a été modifié avec succès ✅</p>
    <?php endif; ?>

    <article>

        <h2>
            <?= htmlspecialchars($utilisateur["prenom"]) ?>
            <?= htmlspecialchars($utilisateur["nom"]) ?>
        </h2>

        <p>
            <strong>Email :</strong>
            <?= htmlspecialchars($utilisateur["email"]) ?>
        </p>

        <p>
            <strong>Téléphone :</strong>

            <?= !empty($utilisateur["telephone"])
                ? htmlspecialchars($utilisateur["telephone"])
                : "Non renseigné" ?>
        </p>

        <p>
            <strong>Adresse :</strong>

            <?= !empty($utilisateur["adresse_"])
                ? htmlspecialchars($utilisateur["adresse_"])
                : "Non renseignée" ?>
        </p>

        <p>
            <strong>Rôle :</strong>
            <?= htmlspecialchars($utilisateur["role"]) ?>
        </p>

        <p>
            <strong>Inscrit depuis le :</strong>

            <?= date(
                "d/m/Y",
                strtotime($utilisateur["date_inscription"])
            ) ?>
        </p>

        <p>
            <a href="modifier_profil.php">
                Modifier mon profil
            </a>
        </p>

        <p>
            <a href="abonnement.php">
                Mon abonnement
            </a>

            <a href="mes_paiements.php">
                Mes paiements
            </a>
        </p>

        <p>
            <a href="deconnexion.php">
                Se déconnecter
            </a>
        </p>

    </article>

</body>
</html>