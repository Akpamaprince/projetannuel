<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$erreur = "";

// Récupérer l’abonnement actif
$requete = $pdo->prepare(
    "SELECT *
     FROM ABONNEMENT
     WHERE id_utilisateur = ?
       AND statut = 'actif'
       AND date_fin >= CURDATE()
     ORDER BY date_fin DESC
     LIMIT 1"
);

$requete->execute([$idUtilisateur]);
$abonnement = $requete->fetch();

// Créer un abonnement
if ($_SERVER["REQUEST_METHOD"] === "POST" && !$abonnement) {
    $formule = $_POST["formule"] ?? "";

    if ($formule === "mensuel") {
        $prix = 9.99;
        $dateFin = date("Y-m-d", strtotime("+1 month"));
    } elseif ($formule === "annuel") {
        $prix = 99.00;
        $dateFin = date("Y-m-d", strtotime("+1 year"));
    } else {
        $erreur = "Choisissez une formule valide.";
    }

    if ($erreur === "") {
        try {
            $pdo->beginTransaction();

            // Créer l’abonnement
            $requete = $pdo->prepare(
                "INSERT INTO ABONNEMENT (
                    formule,
                    date_debut,
                    date_fin,
                    prix,
                    statut,
                    id_utilisateur
                ) VALUES (?, CURDATE(), ?, ?, 'actif', ?)"
            );

            $requete->execute([
                $formule,
                $dateFin,
                $prix,
                $idUtilisateur
            ]);

            // Créer le paiement simulé
            $referencePaiement =
                "SIM-" . strtoupper(substr(md5(uniqid()), 0, 10));

            $requete = $pdo->prepare(
                "INSERT INTO PAIEMENT (
                    montant,
                    date_paiement,
                    moyen_paiement,
                    reference_stripe,
                    type_paiement,
                    statut,
                    id_utilisateur
                ) VALUES (
                    ?,
                    NOW(),
                    'carte',
                    ?,
                    'abonnement',
                    'reussi',
                    ?
                )"
            );

            $requete->execute([
                $prix,
                $referencePaiement,
                $idUtilisateur
            ]);

            $pdo->commit();

            header("Location: abonnement.php?creation=reussie");
            exit;

        } catch (PDOException $erreurBDD) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreur = "Impossible d’activer l’abonnement.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon abonnement - UpcycleConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Mon abonnement</h1>

        <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (isset($_GET["creation"])): ?>
        <p>Votre abonnement a été activé ✅</p>
    <?php endif; ?>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if ($abonnement): ?>

        <article>

            <h2>Abonnement actif ✅</h2>

            <p>
                <strong>Formule :</strong>
                <?= htmlspecialchars($abonnement["formule"]) ?>
            </p>

            <p>
                <strong>Date de début :</strong>
                <?= date("d/m/Y", strtotime($abonnement["date_debut"])) ?>
            </p>

            <p>
                <strong>Date de fin :</strong>
                <?= date("d/m/Y", strtotime($abonnement["date_fin"])) ?>
            </p>

            <p>
                <strong>Prix :</strong>
                <?= number_format(
                    (float) $abonnement["prix"],
                    2,
                    ",",
                    " "
                ) ?> €
            </p>

            <p>
                <strong>Statut :</strong>
                <?= htmlspecialchars($abonnement["statut"]) ?>
            </p>

        </article>

    <?php else: ?>

        <article>

            <h2>Choisissez votre formule</h2>

            <form method="POST">

                <label>
                    <input
                        type="radio"
                        name="formule"
                        value="mensuel"
                        required
                    >
                    Formule mensuelle — 9,99 €
                </label>

                <label>
                    <input
                        type="radio"
                        name="formule"
                        value="annuel"
                        required
                    >
                    Formule annuelle — 99,00 €
                </label>

                <button type="submit">
                    Activer mon abonnement
                </button>

            </form>

        </article>

    <?php endif; ?>

</body>
</html>