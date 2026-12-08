
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation de terrains</title>

    <link rel="stylesheet" href="/reservation_terrains/css/style.css">
</head>

<body>

<header>
    <nav class="navbar">
        <ul>
            <li>
                <a href="/reservation_terrains/index.php">Accueil</a>
            </li>

            <li>
                <a href="/reservation_terrains/pages/terrains.php">Terrains</a>
            </li>

            <li>
                <a href="/reservation_terrains/pages/connexion.php">Connexion</a>
            </li>

            <li>
                <a href="/reservation_terrains/pages/inscription.php">Inscription</a>
            </li>
        </ul>

        <div class="user-info">

            <?php if (isset($_SESSION["utilisateur"])): ?>

                <span>
                    Bienvenue,
                    <?= htmlspecialchars($_SESSION["utilisateur"]["prenom"]) ?>
                </span>

                <a href="/reservation_terrains/includes/deconnexion.php">
    Déconnexion
</a>

            <?php else: ?>

                <a href="/reservation_terrains/pages/connexion.php">
                    Connexion
                </a>

                <a href="/reservation_terrains/pages/inscription.php">
                    Inscription
                </a>

            <?php endif; ?>

        </div>
    </nav>
</header>

