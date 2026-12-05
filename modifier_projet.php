<?php

session_start();

require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idProjet = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$message = "";

if (!$idProjet) {
    die("Projet introuvable.");
}

$requete = $pdo->prepare(
    "SELECT * FROM PROJET_UPCYCLING
     WHERE Id_PROJET_UPCYCLING = ? AND id_utilisateur = ?"
);

$requete->execute([
    $idProjet,
    $_SESSION["id_utilisateur"]
]);

$projet = $requete->fetch();

if (!$projet) {
    die("Vous ne pouvez pas modifier ce projet.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $etatAvancement = $_POST["etat_avancement"] ?? "";
    $photo = trim($_POST["photo"] ?? "");

    $etatsAutorises = ["idee", "en_cours", "termine"];

    if ($titre === "" || $description === "" || $etatAvancement === "") {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!in_array($etatAvancement, $etatsAutorises, true)) {
        $message = "L’état d’avancement est incorrect.";
    } elseif ($photo !== "" && !filter_var($photo, FILTER_VALIDATE_URL)) {
        $message = "L’adresse de la photo n’est pas valide.";
    } else {
        $modification = $pdo->prepare(
            "UPDATE PROJET_UPCYCLING
             SET titre = ?, description = ?, etat_avancement = ?, photo = ?
             WHERE Id_PROJET_UPCYCLING = ? AND id_utilisateur = ?"
        );

        $modification->execute([
            $titre,
            $description,
            $etatAvancement,
            $photo,
            $idProjet,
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
    <title>Modifier un projet - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Modifier le projet</h1>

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
            value="<?= htmlspecialchars($projet["titre"]) ?>"
            required
        ><br><br>

        <label for="description">Description *</label><br>
        <textarea
            id="description"
            name="description"
            rows="7"
            required
        ><?= htmlspecialchars($projet["description"]) ?></textarea><br><br>

        <label for="etat_avancement">État d’avancement *</label><br>
        <select id="etat_avancement" name="etat_avancement" required>

            <option
                value="idee"
                <?= $projet["etat_avancement"] === "idee" ? "selected" : "" ?>
            >
                Idée
            </option>

            <option
                value="en_cours"
                <?= $projet["etat_avancement"] === "en_cours" ? "selected" : "" ?>
            >
                En cours
            </option>

            <option
                value="termine"
                <?= $projet["etat_avancement"] === "termine" ? "selected" : "" ?>
            >
                Terminé
            </option>

        </select><br><br>

        <label for="photo">Adresse internet de la photo</label><br>
        <input
            type="url"
            id="photo"
            name="photo"
            value="<?= htmlspecialchars($projet["photo"] ?? "") ?>"
        ><br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <p><a href="projets.php">Annuler</a></p>

</body>
</html>