<?php

require_once __DIR__ . "/config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";
    $telephone = trim($_POST["telephone"] ?? "");
    $adresse = trim($_POST["adresse"] ?? "");

    if (
        $nom === "" ||
        $prenom === "" ||
        $email === "" ||
        $motDePasse === ""
    ) {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "L’adresse email n’est pas valide.";
    } elseif (strlen($motDePasse) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $verification = $pdo->prepare(
            "SELECT id_utilisateur FROM UTILISATEUR WHERE email = ?"
        );
        $verification->execute([$email]);

        if ($verification->fetch()) {
            $message = "Cette adresse email est déjà utilisée.";
        } else {
            $motDePasseChiffre = password_hash(
                $motDePasse,
                PASSWORD_DEFAULT
            );

            $insertion = $pdo->prepare(
                "INSERT INTO UTILISATEUR
                (nom, prenom, email, mot_de_passe_, telephone, adresse_, role, date_inscription)
                VALUES (?, ?, ?, ?, ?, ?, 'utilisateur', NOW())"
            );

            $insertion->execute([
                $nom,
                $prenom,
                $email,
                $motDePasseChiffre,
                $telephone,
                $adresse
            ]);

            $message = "Inscription réussie ✅";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - UpcycleConnect</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nom *</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Prénom *</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Email *</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe *</label><br>
        <input type="password" name="mot_de_passe" minlength="8" required><br><br>

        <label>Téléphone</label><br>
        <input type="tel" name="telephone"><br><br>

        <label>Adresse</label><br>
        <input type="text" name="adresse"><br><br>

        <button type="submit">S’inscrire</button>
    </form>

    <p><a href="index.php">Retour à l’accueil</a></p>

</body>
</html>