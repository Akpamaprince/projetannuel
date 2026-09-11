<?php

session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: projets.php");
    exit;
}

$idProjet = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$idProjet) {
    header("Location: projets.php");
    exit;
}

$suppression = $pdo->prepare(
    "DELETE FROM PROJET_UPCYCLING
     WHERE Id_PROJET_UPCYCLING = ? AND id_utilisateur = ?"
);

$suppression->execute([
    $idProjet,
    $_SESSION["id_utilisateur"]
]);

header("Location: projets.php");
exit;