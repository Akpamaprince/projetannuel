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
    $etatAvancement = $_POST["etat_avancement"] ?? "";
    $photo = trim($_POST["photo"] ?? "");

    $etatsAutorises = [
        "idee",
        "en_cours",
        "termine"
    ];

    if ($titre === "" || $description === "" || $etatAvancement === "") {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!in_array($etatAvancement, $etatsAutorises, true)) {
        $message = "L’état d’avancement est incorrect.";
    } elseif ($photo !== "" && !filter_var($photo, FILTER_VALIDATE_URL)) {
        $message = "L’adresse de la photo n’est pas valide.";
    } else {
        $requete = $pdo->prepare(
            "INSERT INTO PROJET_UPCYCLING
            (titre, description, date_creation, etat_avancement, photo, mis_en_avant, id_utilisateur)
            VALUES (?, ?, NOW(), ?, ?, 0, ?)"
        );

        $requete->execute([
            $titre,
            $description,
            $etatAvancement,
            $photo,
            $_SESSION["id_utilisateur"]
        ]);

        header("Location: projets.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un projet - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Créer un projet d’upcycling</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="titre">Titre du projet *</label><br>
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
            rows="7"
            required
        ></textarea><br><br>

        <label for="etat_avancement">État d’avancement *</label><br>
        <select id="etat_avancement" name="etat_avancement" required>
            <option value="">Choisir</option>
            <option value="idee">Idée</option>
            <option value="en_cours">En cours</option>
            <option value="termine">Terminé</option>
        </select><br><br>

        <label for="photo">Adresse internet d’une photo</label><br>
        <input
            type="url"
            id="photo"
            name="photo"
            placeholder="https://exemple.com/photo.jpg"
        ><br><br>

        <button type="submit">Créer le projet</button>

    </form>

    <p><a href="projets.php">Retour aux projets</a></p>

</body>
</html>