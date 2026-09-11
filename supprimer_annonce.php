<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: annonces.php");
    exit;
}

$idAnnonce = (int) ($_POST["id"] ?? 0);
$idUtilisateur = (int) $_SESSION["id_utilisateur"];

if ($idAnnonce <= 0) {
    header("Location: annonces.php");
    exit;
}

// Vérifier que l’annonce appartient bien à l’utilisateur connecté
$requete = $pdo->prepare(
    "SELECT Id_ANNONCE
     FROM ANNONCE
     WHERE Id_ANNONCE = ?
       AND id_utilisateur = ?"
);

$requete->execute([$idAnnonce, $idUtilisateur]);
$annonce = $requete->fetch();

if (!$annonce) {
    http_response_code(403);
    exit("Suppression interdite.");
}

try {
    $pdo->beginTransaction();

    // Supprimer les dépôts liés aux objets de l’annonce
    $requete = $pdo->prepare(
        "DELETE FROM DEPOT
         WHERE Id_OBJET IN (
             SELECT Id_OBJET
             FROM OBJET
             WHERE Id_ANNONCE = ?
         )"
    );
    $requete->execute([$idAnnonce]);

    // Supprimer les utilisations des objets dans les projets
    $requete = $pdo->prepare(
        "DELETE FROM UTILISER
         WHERE Id_OBJET IN (
             SELECT Id_OBJET
             FROM OBJET
             WHERE Id_ANNONCE = ?
         )"
    );
    $requete->execute([$idAnnonce]);

    // Supprimer les objets de l’annonce
    $requete = $pdo->prepare(
        "DELETE FROM OBJET
         WHERE Id_ANNONCE = ?"
    );
    $requete->execute([$idAnnonce]);

    // Supprimer enfin l’annonce
    $requete = $pdo->prepare(
        "DELETE FROM ANNONCE
         WHERE Id_ANNONCE = ?
           AND id_utilisateur = ?"
    );
    $requete->execute([$idAnnonce, $idUtilisateur]);

    $pdo->commit();

    header("Location: annonces.php?suppression=reussie");
    exit;

} catch (Throwable $erreur) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit("Impossible de supprimer cette annonce.");
}