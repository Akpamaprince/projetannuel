<nav>
    <a href="index.php">Accueil</a>
    <a href="annonces.php">Annonces</a>
    <a href="formations.php">Formations</a>
    <a href="evenements.php">Événements</a>
    <a href="projets.php">Projets</a>
    <a href="conseils.php">Conseils</a>

    <?php if (isset($_SESSION["id_utilisateur"])): ?>

        <a href="profil.php">Mon profil</a>
        <a href="abonnement.php">Abonnement</a>
        <a href="mes_paiements.php">Mes paiements</a>
        <a href="mes_depots.php">Mes dépôts</a>
        <a href="notifications.php">Notifications</a>

        <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
            <a href="admin_depots.php">Administration</a>
        <?php endif; ?>

        <a href="deconnexion.php">Déconnexion</a>

    <?php else: ?>

        <a href="connexion.php">Connexion</a>
        <a href="inscription.php">Inscription</a>

    <?php endif; ?>
</nav>