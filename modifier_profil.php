<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$erreur = "";

$requete = $pdo->prepare(
    "SELECT nom, prenom, telephone, adresse_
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $adresse = trim($_POST["adresse"] ?? "");

    if ($nom === "" || $prenom === "") {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        $requete = $pdo->prepare(
            "UPDATE UTILISATEUR
             SET nom = ?,
                 prenom = ?,
                 telephone = ?,
                 adresse_ = ?
             WHERE id_utilisateur = ?"
        );

        $requete->execute([
            $nom,
            $prenom,
            $telephone,
            $adresse,
            $idUtilisateur
        ]);

        // Actualiser les informations enregistrées dans la session
        $_SESSION["nom"] = $nom;
        $_SESSION["prenom"] = $prenom;

        header("Location: profil.php?modification=reussie");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Modifier mon profil</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="profil.php">Mon profil</a>
    </nav>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="nom">Nom *</label>
        <input
            id="nom"
            name="nom"
            type="text"
            maxlength="50"
            value="<?= htmlspecialchars($utilisateur["nom"]) ?>"
            required
        >

        <label for="prenom">Prénom *</label>
        <input
            id="prenom"
            name="prenom"
            type="text"
            maxlength="50"
            value="<?= htmlspecialchars($utilisateur["prenom"]) ?>"
            required
        >

        <label for="telephone">Téléphone</label>
        <input
            id="telephone"
            name="telephone"
            type="tel"
            maxlength="20"
            value="<?= htmlspecialchars(
                $utilisateur["telephone"] ?? ""
            ) ?>"
        >

        <label for="adresse">Adresse</label>
        <input
            id="adresse"
            name="adresse"
            type="text"
            maxlength="255"
            value="<?= htmlspecialchars(
                $utilisateur["adresse_"] ?? ""
            ) ?>"
        >

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

    <p>
        <a href="profil.php">Annuler et revenir au profil</a>
    </p>

</body>
</html>