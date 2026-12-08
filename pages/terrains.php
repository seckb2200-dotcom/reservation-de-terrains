
<?php

session_start();

require '../includes/connexion_db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {
    header("Location: /reservation_terrains/pages/connexion.php");
    exit();
}

$erreur = "";
$terrains = [];

try {

    // Récupérer tous les terrains
    $sql = "SELECT * FROM terrains ORDER BY id DESC";

    $requete = $pdo->prepare($sql);
    $requete->execute();

    $terrains = $requete->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $erreur = "Impossible de récupérer les terrains.";

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nos terrains - SportRéservation</title>

   

</head>

<body>

<header>

    <h2>SportRéservation</h2>

    <nav>

        <a href="/reservation_terrains/index.php">
            Accueil
        </a>

        <a href="/reservation_terrains/pages/terrains.php">
            Terrains
        </a>

        <a href="/reservation_terrains/pages/reservation.php">
            Réservations
        </a>

        <a href="/reservation_terrains/pages/profil.php">
            Mon profil
        </a>

        <a href="/reservation_terrains/includes/deconnexion.php">
            Déconnexion
        </a>

    </nav>

</header>


<main>

    <h1>
        Nos terrains
    </h1>


    <?php if (!empty($erreur)): ?>

        <div class="message-erreur">

            <?= htmlspecialchars($erreur) ?>

        </div>


    <?php elseif (empty($terrains)): ?>

        <div class="aucun-terrain">

            Aucun terrain disponible pour le moment.

        </div>


    <?php else: ?>

        <div class="terrains-grid">

            <?php foreach ($terrains as $terrain): ?>

                <div class="terrain-card">

                    <h2>
                        <?= htmlspecialchars(
                            $terrain["nom"] ?? "Terrain"
                        ) ?>
                    </h2>


                    <?php if (isset($terrain["description"])): ?>

                        <p>
                            <?= htmlspecialchars(
                                $terrain["description"]
                            ) ?>
                        </p>

                    <?php endif; ?>


                    <?php if (isset($terrain["type"])): ?>

                        <p>

                            <strong>Type :</strong>

                            <?= htmlspecialchars(
                                $terrain["type"]
                            ) ?>

                        </p>

                    <?php endif; ?>


                    <?php if (isset($terrain["prix"])): ?>

                        <p>

                            <strong>Prix :</strong>

                            <?= htmlspecialchars(
                                $terrain["prix"]
                            ) ?>

                        </p>

                    <?php endif; ?>


                    <a
                        href="/reservation_terrains/pages/reservation.php?id=<?= (int)$terrain["id"] ?>"
                        class="btn-reserver"
                    >
                        Réserver
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>


<footer>

    <p>
        © 2026 SportRéservation
    </p>

</footer>

</body>

</html>

