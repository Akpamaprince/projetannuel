<?php

session_start();

// Vider toutes les données de session
$_SESSION = [];

// Supprimer également le cookie de session
if (ini_get("session.use_cookies")) {
    $parametres = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $parametres["path"],
        $parametres["domain"],
        $parametres["secure"],
        $parametres["httponly"]
    );
}

// Détruire la session
session_destroy();

header("Location: index.php");
exit;