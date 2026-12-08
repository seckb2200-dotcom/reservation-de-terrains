<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav>
    <a href="/reservation_terrains/index.php">Accueil</a>

    <a href="/reservation_terrains/pages/terrains.php">
        Terrains
    </a>

    <?php if (isset($_SESSION["utilisateur"])): ?>

        <a href="/reservation_terrains/pages/reserver.php">
            Réserver
        </a>

        <a href="/reservation_terrains/pages/mes_reservations.php">
            Mes réservations
        </a>

        <a href="/reservation_terrains/pages/profil.php">
            Mon profil
        </a>

        <a href="/reservation_terrains/includes/deconnexion.php">Déconnexion</a>

    <?php else: ?>

        <a href="/reservation_terrains/pages/connexion.php">
            Connexion
        </a>

        <a href="/reservation_terrains/pages/inscription.php">
            Inscription
        </a>

    <?php endif; ?>
</nav>