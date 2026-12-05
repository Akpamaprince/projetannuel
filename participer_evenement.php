<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: evenements.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$idEvenement = (int) ($_POST["id_evenement"] ?? 0);

if ($idEvenement <= 0) {
    header("Location: evenements.php");
    exit;
}

// Vérifier que l’événement existe et qu’il reste des places
$requete = $pdo->prepare(
    "SELECT places_disponibles
     FROM EVENEMENT
     WHERE Id_EVENEMENT = ?"
);
$requete->execute([$idEvenement]);
$evenement = $requete->fetch();

if (!$evenement || (int) $evenement["places_disponibles"] <= 0) {
    header("Location: evenements.php?erreur=indisponible");
    exit;
}

// Vérifier si l’utilisateur participe déjà
$requete = $pdo->prepare(
    "SELECT COUNT(*)
     FROM PARTICIPER
     WHERE id_utilisateur = ?
       AND Id_EVENEMENT = ?"
);
$requete->execute([$idUtilisateur, $idEvenement]);

if ((int) $requete->fetchColumn() > 0) {
    header("Location: evenements.php?erreur=deja_inscrit");
    exit;
}

// Enregistrer la participation
$requete = $pdo->prepare(
    "INSERT INTO PARTICIPER (
        id_utilisateur,
        Id_EVENEMENT,
        statut_participation,
        date_inscription
    ) VALUES (?, ?, 'confirmee', NOW())"
);
$requete->execute([$idUtilisateur, $idEvenement]);

header("Location: evenements.php?participation=reussie");
exit;