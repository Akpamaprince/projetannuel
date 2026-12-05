<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$erreur = "";

// Récupérer les annonces appartenant à l’utilisateur
$requete = $pdo->prepare(
    "SELECT Id_ANNONCE, titre
     FROM ANNONCE
     WHERE id_utilisateur = ?
     ORDER BY date_publication DESC"
);
$requete->execute([$idUtilisateur]);
$annonces = $requete->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idAnnonce = (int) ($_POST["id_annonce"] ?? 0);
    $nom = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $categorie = trim($_POST["categorie"] ?? "");
    $etat = trim($_POST["etat"] ?? "");
    $poids = (float) ($_POST["poids"] ?? 0);
    $photo = trim($_POST["photo"] ?? "");

    if (
        $idAnnonce <= 0 ||
        $nom === "" ||
        $description === "" ||
        $categorie === "" ||
        $etat === ""
    ) {
        $erreur = "Remplissez tous les champs obligatoires.";
    } else {
        // Vérifier que l’annonce appartient bien à l’utilisateur
        $requete = $pdo->prepare(
            "SELECT COUNT(*)
             FROM ANNONCE
             WHERE Id_ANNONCE = ?
               AND id_utilisateur = ?"
        );
        $requete->execute([$idAnnonce, $idUtilisateur]);

        if ((int) $requete->fetchColumn() === 0) {
            $erreur = "Cette annonce ne vous appartient pas.";
        } else {
            $requete = $pdo->prepare(
                "INSERT INTO OBJET (
                    nom,
                    description,
                    categorie,
                    etat,
                    poids,
                    photo,
                    Id_ANNONCE
                ) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $requete->execute([
                $nom,
                $description,
                $categorie,
                $etat,
                $poids,
                $photo,
                $idAnnonce
            ]);

            header("Location: creer_depot.php?objet=cree");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un objet - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Ajouter un objet</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="annonces.php">Annonces</a>
        <a href="creer_depot.php">Déposer un objet</a>
    </nav>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if (empty($annonces)): ?>

        <article>
            <p>Vous devez d’abord publier une annonce.</p>
            <p>
                <a href="creer_annonce.php">Publier une annonce</a>
            </p>
        </article>

    <?php else: ?>

        <form method="POST">

            <label for="id_annonce">Annonce associée *</label>
            <select id="id_annonce" name="id_annonce" required>
                <option value="">Choisir une annonce</option>

                <?php foreach ($annonces as $annonce): ?>
                    <option value="<?= (int) $annonce["Id_ANNONCE"] ?>">
                        <?= htmlspecialchars($annonce["titre"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nom">Nom de l’objet *</label>
            <input id="nom" name="nom" type="text" required>

            <label for="description">Description *</label>
            <textarea
                id="description"
                name="description"
                required
            ></textarea>

            <label for="categorie">Catégorie *</label>
            <select id="categorie" name="categorie" required>
                <option value="">Choisir</option>
                <option value="mobilier">Mobilier</option>
                <option value="bois">Bois</option>
                <option value="textile">Textile</option>
                <option value="electronique">Électronique</option>
                <option value="autre">Autre</option>
            </select>

            <label for="etat">État *</label>
            <select id="etat" name="etat" required>
                <option value="">Choisir</option>
                <option value="bon">Bon état</option>
                <option value="usage">Usagé</option>
                <option value="a_reparer">À réparer</option>
            </select>

            <label for="poids">Poids en kilogrammes</label>
            <input
                id="poids"
                name="poids"
                type="number"
                min="0"
                step="0.01"
                value="0"
            >

            <label for="photo">Adresse de la photo</label>
            <input
                id="photo"
                name="photo"
                type="text"
                placeholder="Exemple : assets/images/chaise.jpg"
            >

            <button type="submit">Ajouter cet objet</button>

        </form>

    <?php endif; ?>

</body>
</html>