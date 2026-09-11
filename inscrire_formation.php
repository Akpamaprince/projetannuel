<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formations.php");
    exit;
}

$idUtilisateur = (int) $_SESSION["id_utilisateur"];
$idFormation = trim($_POST["id_formation"] ?? "");

if ($idFormation === "") {
    header("Location: formations.php");
    exit;
}

// Vérifier que la formation existe et qu’il reste des places
$requete = $pdo->prepare(
    "SELECT places_disponibles
     FROM FORMATION
     WHERE id_formation = ?"
);
$requete->execute([$idFormation]);
$formation = $requete->fetch();

if (!$formation || (int) $formation["places_disponibles"] <= 0) {
    header("Location: formations.php?erreur=indisponible");
    exit;
}

// Vérifier si l’utilisateur est déjà inscrit
$requete = $pdo->prepare(
    "SELECT COUNT(*)
     FROM S_INSCRIRE
     WHERE id_utilisateur = ?
       AND id_formation = ?"
);
$requete->execute([$idUtilisateur, $idFormation]);

if ((int) $requete->fetchColumn() > 0) {
    header("Location: formations.php?erreur=deja_inscrit");
    exit;
}

// Enregistrer l’inscription
$requete = $pdo->prepare(
    "INSERT INTO S_INSCRIRE (
        id_utilisateur,
        id_formation,
        date_inscription,
        statut_inscription
    ) VALUES (?, ?, NOW(), 'confirmee')"
);
$requete->execute([$idUtilisateur, $idFormation]);

header("Location: formations.php?inscription=reussie");
exit;