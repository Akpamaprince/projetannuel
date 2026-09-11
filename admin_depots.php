<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];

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

// Accepter ou refuser une demande
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idDepot = trim($_POST["id_depot"] ?? "");
    $action = $_POST["action"] ?? "";

    if ($idDepot !== "" && in_array($action, ["valider", "refuser"], true)) {

        // Retrouver le propriétaire et le nom de l’objet
        $requete = $pdo->prepare(
            "SELECT
                DEPOT.id_utilisateur,
                OBJET.nom AS nom_objet
             FROM DEPOT
             INNER JOIN OBJET
                ON DEPOT.Id_OBJET = OBJET.Id_OBJET
             WHERE DEPOT.id_depot = ?
               AND DEPOT.statut = 'en_attente'"
        );
        $requete->execute([$idDepot]);
        $depot = $requete->fetch();

        if ($depot) {
            $pdo->beginTransaction();

            try {
                if ($action === "valider") {
                    $nouveauStatut = "valide";
                    $titre = "Demande de dépôt validée";
                    $messageNotification =
                        "Votre demande de dépôt pour l’objet « " .
                        $depot["nom_objet"] .
                        " » a été validée. Vos codes sont disponibles.";
                    $typeNotification = "depot_valide";
                    $messageRedirection = "valide";
                } else {
                    $nouveauStatut = "refuse";
                    $titre = "Demande de dépôt refusée";
                    $messageNotification =
                        "Votre demande de dépôt pour l’objet « " .
                        $depot["nom_objet"] .
                        " » a été refusée.";
                    $typeNotification = "depot_refuse";
                    $messageRedirection = "refuse";
                }

                // Modifier le dépôt
                $requete = $pdo->prepare(
                    "UPDATE DEPOT
                     SET statut = ?,
                         date_validation = NOW()
                     WHERE id_depot = ?
                       AND statut = 'en_attente'"
                );
                $requete->execute([$nouveauStatut, $idDepot]);

                // Créer la notification
                $requete = $pdo->prepare(
                    "INSERT INTO NOTIFICATION (
                        titre,
                        message,
                        date_envoi,
                        type_notification,
                        est_lue,
                        id_utilisateur
                    ) VALUES (?, ?, NOW(), ?, 0, ?)"
                );

                $requete->execute([
                    $titre,
                    $messageNotification,
                    $typeNotification,
                    (int) $depot["id_utilisateur"]
                ]);

                $pdo->commit();

                header(
                    "Location: admin_depots.php?message=" .
                    $messageRedirection
                );
                exit;
            } catch (Throwable $erreur) {
                $pdo->rollBack();
                exit("Erreur pendant le traitement de la demande.");
            }
        }
    }
}

$requete = $pdo->query(
    "SELECT
        DEPOT.*,
        OBJET.nom AS nom_objet,
        CONTENEUR.localisation,
        UTILISATEUR.prenom,
        UTILISATEUR.nom
     FROM DEPOT
     INNER JOIN OBJET
        ON DEPOT.Id_OBJET = OBJET.Id_OBJET
     INNER JOIN CONTENEUR
        ON DEPOT.id_conteneur = CONTENEUR.id_conteneur
     INNER JOIN UTILISATEUR
        ON DEPOT.id_utilisateur = UTILISATEUR.id_utilisateur
     ORDER BY DEPOT.date_demande DESC"
);

$depots = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration des dépôts</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Administration des dépôts</h1>

    <?php require __DIR__ . "/includes/navigation.php"; ?>

    <?php if (($_GET["message"] ?? "") === "valide"): ?>
        <p>Demande validée ✅</p>
    <?php endif; ?>

    <?php if (($_GET["message"] ?? "") === "refuse"): ?>
        <p>Demande refusée.</p>
    <?php endif; ?>

    <?php if (empty($depots)): ?>

        <article>
            <p>Aucune demande de dépôt.</p>
        </article>

    <?php else: ?>

        <?php foreach ($depots as $depot): ?>

            <article>

                <h2><?= htmlspecialchars($depot["nom_objet"]) ?></h2>

                <p>
                    <strong>Demandeur :</strong>
                    <?= htmlspecialchars($depot["prenom"]) ?>
                    <?= htmlspecialchars($depot["nom"]) ?>
                </p>

                <p>
                    <strong>Conteneur :</strong>
                    <?= htmlspecialchars($depot["localisation"]) ?>
                </p>

                <p>
                    <strong>Date :</strong>
                    <?= date(
                        "d/m/Y à H:i",
                        strtotime($depot["date_demande"])
                    ) ?>
                </p>

                <p>
                    <strong>Statut :</strong>
                    <?= htmlspecialchars($depot["statut"]) ?>
                </p>

                <?php if ($depot["statut"] === "en_attente"): ?>

                    <form method="POST">
                        <input
                            type="hidden"
                            name="id_depot"
                            value="<?= htmlspecialchars($depot["id_depot"]) ?>"
                        >

                        <button
                            type="submit"
                            name="action"
                            value="valider"
                        >
                            Valider la demande
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="refuser"
                        >
                            Refuser la demande
                        </button>
                    </form>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>