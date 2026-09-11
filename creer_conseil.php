<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$erreur = "";

// Vérifier que l’utilisateur est administrateur
$requete = $pdo->prepare(
    "SELECT role
     FROM UTILISATEUR
     WHERE id_utilisateur = ?"
);
$requete->execute([$idUtilisateur]);
$utilisateur = $requete->fetch();

if (!$utilisateur || $utilisateur["role"] !== "admin") {
    http_response_code(403);
    exit("Accès interdit : compte administrateur obligatoire.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");

    if ($titre === "" || $contenu === "") {
        $erreur = "Remplissez tous les champs.";
    } else {
        $requete = $pdo->prepare(
            "INSERT INTO CONSEIL (
                titre,
                contenu,
                date_publication,
                statut,
                id_utilisateur
            ) VALUES (?, ?, NOW(), 'publie', ?)"
        );

        $requete->execute([
            $titre,
            $contenu,
            $idUtilisateur
        ]);

        header("Location: conseils.php?creation=reussie");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier un conseil - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Publier un conseil</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="conseils.php">Conseils</a>
        <a href="admin_depots.php">Administration</a>
    </nav>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="titre">Titre *</label>
        <input
            id="titre"
            name="titre"
            type="text"
            maxlength="100"
            required
        >

        <label for="contenu">Contenu du conseil *</label>
        <textarea
            id="contenu"
            name="contenu"
            rows="10"
            required
        ></textarea>

        <button type="submit">
            Publier le conseil
        </button>

    </form>

    <p>
        <a href="conseils.php">Retour aux conseils</a>
    </p>

</body>
</html>