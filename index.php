
<?php

session_start();

// Récupérer le prénom de l'utilisateur connecté
if (isset($_SESSION["utilisateur"])) {
    $nom = $_SESSION["utilisateur"]["prenom"];
} else {
    $nom = "visiteur";
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SportRéservation - Accueil</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        /* MENU */

        header {
            background-color: #0d6efd;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        nav {
            display: flex;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 16px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* ACCUEIL */

        .hero {
            width: 100%;
            height: 500px;
            position: relative;
            overflow: hidden;
            background-color: #333;
        }

        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            background-color: rgba(0, 0, 0, 0.55);
            padding: 40px;
            border-radius: 10px;
            min-width: 500px;
        }

        .hero-content h1 {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            padding: 14px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 17px;
        }

        .btn:hover {
            background-color: #084298;
        }

        /* PRESENTATION */

        .presentation {
            text-align: center;
            padding: 50px 20px;
        }

        .presentation h2 {
            font-size: 30px;
            color: #333;
            margin-bottom: 20px;
        }

        .presentation p {
            font-size: 18px;
            color: #555;
            max-width: 700px;
            margin: auto;
            line-height: 1.6;
        }

        /* FOOTER */

        footer {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

    </style>

</head>

<body>

<!-- ================= MENU ================= -->

<header>

    <div class="logo">
        SportRéservation
    </div>

    <nav>

        <!-- Accueil -->
        <a href="/reservation_terrains/index.php">
            Accueil
        </a>

        <!-- Terrains -->
        <a href="/reservation_terrains/pages/terrains.php">
            Terrains
        </a>

        <!-- Réservations -->
        <a href="/reservation_terrains/pages/reservation.php">
            Réservations
        </a>


        <?php if (isset($_SESSION["utilisateur"])): ?>

            <!-- Profil -->
            <a href="/reservation_terrains/pages/profil.php">
                Mon profil
            </a>

            <!-- Déconnexion -->
            <a href="/reservation_terrains/includes/deconnexion.php">
                Déconnexion
            </a>

        <?php else: ?>

            <!-- Connexion -->
            <a href="/reservation_terrains/pages/connexion.php">
                Connexion
            </a>

            <!-- Inscription -->
            <a href="/reservation_terrains/pages/inscription.php">
                Inscription
            </a>

        <?php endif; ?>

    </nav>

</header>


<!-- ================= IMAGE / ACCUEIL ================= -->

<section class="hero">

    <div class="hero-content">

        <h1>
            Bienvenue <?= htmlspecialchars($nom) ?> !
        </h1>

        <p>
            Réservez facilement votre terrain de sport.
        </p>

        <a href="/reservation_terrains/pages/terrains.php" class="btn">
            Voir les terrains
        </a>

    </div>

</section>


<!-- ================= PRESENTATION ================= -->

<section class="presentation">

    <h2>
        Bienvenue dans notre plateforme de réservation de terrains
    </h2>

    <p>
        Découvrez nos terrains de sport disponibles et
        réservez facilement le terrain qui vous convient.
        Football, basket, tennis et bien plus encore.
    </p>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <p>
        &copy; 2026 SportRéservation - Tous droits réservés
    </p>

</footer>

</body>

</html>

