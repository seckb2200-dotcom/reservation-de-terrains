
<?php

session_start();

require '../includes/connexion_db.php';


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {

    header("Location: /reservation_terrains/pages/connexion.php");

    exit();
}


// ID de l'utilisateur connecté
$id_utilisateur = $_SESSION["utilisateur"]["id"];


// Récupérer les réservations de l'utilisateur
$sql = "
SELECT
    reservations.id,
    terrains.nom,
    terrains.type,
    terrains.prix,
    reservations.date_reservation,
    reservations.heure_reservation,
    reservations.heure_debut,
    reservations.heure_fin

FROM reservations

INNER JOIN terrains
    ON reservations.terrain_id = terrains.id

WHERE reservations.utilisateur_id = ?

ORDER BY reservations.date_reservation DESC
";


$requete = $pdo->prepare($sql);

$requete->execute([$id_utilisateur]);

$reservations = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes réservations - SportRéservation</title>

    

</head>


<body>


<!-- MENU -->

<header>

    <h2>
        SportRéservation
    </h2>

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


<!-- CONTENU -->

<section>

    <h2 class="section-title">
        Mes réservations
    </h2>


    <div class="form-container">


        <?php if (count($reservations) > 0): ?>


            <table>

                <tr>

                    <th>
                        Terrain
                    </th>

                    <th>
                        Type
                    </th>

                    <th>
                        Date
                    </th>

                    <th>
                        Heure
                    </th>

                    <th>
                        Prix
                    </th>

                </tr>


                <?php foreach ($reservations as $reservation): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($reservation["nom"]) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($reservation["type"]) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($reservation["date_reservation"]) ?>
                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $reservation["heure_debut"]
                            ) ?>

                            -

                            <?= htmlspecialchars(
                                $reservation["heure_fin"]
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $reservation["prix"]
                            ) ?>

                            FCFA

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>


        <?php else: ?>

            <p>
                Vous n'avez aucune réservation pour le moment.
            </p>

        <?php endif; ?>


    </div>

</section>


<!-- FOOTER -->

<footer>

    <p>
        © 2026 SportRéservation - Tous droits réservés
    </p>

</footer>


</body>

</html>

