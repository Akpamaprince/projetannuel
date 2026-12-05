<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $prix = $_POST["prix"] ?? "";
    $typeAnnonce = $_POST["type_annonce"] ?? "";

    if ($titre === "" || $description === "" || $typeAnnonce === "") {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!in_array($typeAnnonce, ["don", "vente"], true)) {
        $message = "Le type d’annonce est incorrect.";
    } elseif ($typeAnnonce === "vente" && (!is_numeric($prix) || $prix < 0)) {
        $message = "Veuillez saisir un prix valide.";
    } else {
        if ($typeAnnonce === "don") {
            $prix = 0;
        }

        $requete = $pdo->prepare(
            "INSERT INTO ANNONCE
            (titre, description, prix, type_annonce, statut, date_publication, id_utilisateur)
            VALUES (?, ?, ?, ?, 'disponible', NOW(), ?)"
        );

        $requete->execute([
            $titre,
            $description,
            $prix,
            $typeAnnonce,
            $_SESSION["id_utilisateur"]
        ]);

        header("Location: annonces.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier une annonce - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Publier une annonce</h1>

    <?php require __DIR__ . "/includes/navigation.php"; ?>
    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="titre">Titre *</label><br>
        <input
            type="text"
            id="titre"
            name="titre"
            maxlength="100"
            required
        ><br><br>

        <label for="description">Description *</label><br>
        <textarea
            id="description"
            name="description"
            rows="6"
            required
        ></textarea><br><br>

        <label for="type_annonce">Type d’annonce *</label><br>
        <select id="type_annonce" name="type_annonce" required>
            <option value="">Choisir</option>
            <option value="don">Don</option>
            <option value="vente">Vente</option>
        </select><br><br>

        <label for="prix">Prix en euros</label><br>
        <input
            type="number"
            id="prix"
            name="prix"
            min="0"
            step="0.01"
            value="0"
        ><br><br>

        <button type="submit">Publier l’annonce</button>

    </form>

    <p><a href="annonces.php">Retour aux annonces</a></p>

</body>
</html>