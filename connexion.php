<?php

session_start();
require_once __DIR__ . "/config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";

    if ($email === "" || $motDePasse === "") {
        $message = "Veuillez remplir tous les champs.";
    } else {
        $requete = $pdo->prepare(
            "SELECT * FROM UTILISATEUR WHERE email = ?"
        );

        $requete->execute([$email]);
        $utilisateur = $requete->fetch();

        if (
            $utilisateur &&
            password_verify(
                $motDePasse,
                $utilisateur["mot_de_passe_"]
            )
        ) {
            session_regenerate_id(true);

            $_SESSION["id_utilisateur"] =
                (int) $utilisateur["id_utilisateur"];

            $_SESSION["prenom"] = $utilisateur["prenom"];
            $_SESSION["nom"] = $utilisateur["nom"];
            $_SESSION["role"] = $utilisateur["role"];

            header("Location: index.php");
            exit;
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UpcycleConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Se connecter</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe</label><br>
        <input type="password" name="mot_de_passe" required><br><br>

        <button type="submit">Se connecter</button>
    </form>

    <p>
        Pas encore de compte ?
        <a href="inscription.php">S’inscrire</a>
    </p>

    <p><a href="index.php">Retour à l’accueil</a></p>

</body>
</html>