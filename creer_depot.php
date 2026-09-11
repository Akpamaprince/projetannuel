<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$message = "";
$erreur = "";

// Récupérer les objets appartenant à l’utilisateur
$requete = $pdo->prepare(
    "SELECT OBJET.Id_OBJET, OBJET.nom
     FROM OBJET
     INNER JOIN ANNONCE
        ON OBJET.Id_ANNONCE = ANNONCE.Id_ANNONCE
     WHERE ANNONCE.id_utilisateur = ?
     ORDER BY OBJET.nom"
);
$requete->execute([$idUtilisateur]);
$objets = $requete->fetchAll();

// Récupérer les conteneurs disponibles
$requete = $pdo->query(
    "SELECT id_conteneur, localisation
     FROM CONTENEUR
     WHERE statut = 'disponible'
     ORDER BY localisation"
);
$conteneurs = $requete->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idObjet = (int) ($_POST["id_objet"] ?? 0);
    $idConteneur = trim($_POST["id_conteneur"] ?? "");

    if ($idObjet <= 0 || $idConteneur === "") {
        $erreur = "Sélectionnez un objet et un conteneur.";
    } else {
        // Vérifier que l’objet appartient bien à l’utilisateur
        $requete = $pdo->prepare(
            "SELECT COUNT(*)
             FROM OBJET
             INNER JOIN ANNONCE
                ON OBJET.Id_ANNONCE = ANNONCE.Id_ANNONCE
             WHERE OBJET.Id_OBJET = ?
               AND ANNONCE.id_utilisateur = ?"
        );
        $requete->execute([$idObjet, $idUtilisateur]);

        if ((int) $requete->fetchColumn() === 0) {
            $erreur = "Cet objet ne vous appartient pas.";
        } else {
            // Vérifier qu’aucun dépôt n’existe déjà pour cet objet
            $requete = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM DEPOT
                 WHERE Id_OBJET = ?"
            );
            $requete->execute([$idObjet]);

            if ((int) $requete->fetchColumn() > 0) {
                $erreur = "Un dépôt existe déjà pour cet objet.";
            } else {
                $idDepot = "DEP" . date("YmdHis");
                $codeOuverture = (string) random_int(100000, 999999);
                $codeBarres = "UPC-" . strtoupper(bin2hex(random_bytes(4)));

                $requete = $pdo->prepare(
                    "INSERT INTO DEPOT (
                        id_depot,
                        date_demande,
                        date_validation,
                        statut,
                        code_ouverture,
                        code_barres,
                        id_conteneur,
                        Id_OBJET,
                        id_utilisateur
                    ) VALUES (?, NOW(), NULL, 'en_attente', ?, ?, ?, ?, ?)"
                );

                $requete->execute([
                    $idDepot,
                    $codeOuverture,
                    $codeBarres,
                    $idConteneur,
                    $idObjet,
                    $idUtilisateur
                ]);

                $message = "Demande de dépôt enregistrée ✅";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demander un dépôt - UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Déposer un objet</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="annonces.php">Annonces</a>
        <a href="formations.php">Formations</a>
        <a href="evenements.php">Événements</a>
        <a href="projets.php">Projets</a>
    </nav>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if (empty($objets)): ?>

        <article>
            <p>
                Vous devez d’abord posséder un objet associé à une annonce.
            </p>
        </article>

    <?php elseif (empty($conteneurs)): ?>

        <article>
            <p>Aucun conteneur disponible pour le moment.</p>
        </article>

    <?php else: ?>

        <form method="POST">

            <label for="id_objet">Objet à déposer *</label>

            <select id="id_objet" name="id_objet" required>
                <option value="">Choisir un objet</option>

                <?php foreach ($objets as $objet): ?>
                    <option value="<?= (int) $objet["Id_OBJET"] ?>">
                        <?= htmlspecialchars($objet["nom"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="id_conteneur">Conteneur *</label>

            <select id="id_conteneur" name="id_conteneur" required>
                <option value="">Choisir un conteneur</option>

                <?php foreach ($conteneurs as $conteneur): ?>
                    <option value="<?= htmlspecialchars(
                        $conteneur["id_conteneur"]
                    ) ?>">
                        <?= htmlspecialchars($conteneur["localisation"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">
                Envoyer la demande de dépôt
            </button>

        </form>

    <?php endif; ?>

</body>
</html>