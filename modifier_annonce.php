<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idAnnonce = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$message = "";

if (!$idAnnonce) {
    die("Annonce introuvable.");
}

$requete = $pdo->prepare(
    "SELECT * FROM ANNONCE
     WHERE Id_ANNONCE = ? AND id_utilisateur = ?"
);

$requete->execute([
    $idAnnonce,
    $_SESSION["id_utilisateur"]
]);

$annonce = $requete->fetch();

if (!$annonce) {
    die("Vous ne pouvez pas modifier cette annonce.");
}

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

        $modification = $pdo->prepare(
            "UPDATE ANNONCE
             SET titre = ?, description = ?, prix = ?, type_annonce = ?
             WHERE Id_ANNONCE = ? AND id_utilisateur = ?"
        );

        $modification->execute([
            $titre,
            $description,
            $prix,
            $typeAnnonce,
            $idAnnonce,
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
    <title>Modifier une annonce - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Modifier l’annonce</h1>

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
            value="<?= htmlspecialchars($annonce["titre"]) ?>"
            required
        ><br><br>

        <label for="description">Description *</label><br>
        <textarea
            id="description"
            name="description"
            rows="6"
            required
        ><?= htmlspecialchars($annonce["description"]) ?></textarea><br><br>

        <label for="type_annonce">Type *</label><br>
        <select id="type_annonce" name="type_annonce" required>
            <option
                value="don"
                <?= $annonce["type_annonce"] === "don" ? "selected" : "" ?>
            >
                Don
            </option>

            <option
                value="vente"
                <?= $annonce["type_annonce"] === "vente" ? "selected" : "" ?>
            >
                Vente
            </option>
        </select><br><br>

        <label for="prix">Prix en euros</label><br>
        <input
            type="number"
            id="prix"
            name="prix"
            min="0"
            step="0.01"
            value="<?= htmlspecialchars($annonce["prix"]) ?>"
        ><br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <p><a href="annonces.php">Annuler</a></p>

</body>
</html>