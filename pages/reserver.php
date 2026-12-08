<?php

session_start();

/* Connexion à la base de données */
require_once '../includes/connexion_db.php';

/* Vérifier si l'utilisateur est connecté */
if (!isset($_SESSION["utilisateur"])) {
    header("Location: ../index.php");
    exit();
}

/* Vérifier si l'identifiant du terrain existe */
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: terrains.php");
    exit();
}

$id_terrain = (int) $_GET["id"];

/* Récupérer les informations du terrain */
$sql = "SELECT * FROM terrains WHERE id = ?";
$requete = $pdo->prepare($sql);
$requete->execute([$id_terrain]);

$terrain = $requete->fetch(PDO::FETCH_ASSOC);

if (!$terrain) {
    echo "Terrain introuvable.";
    exit();
}

$message = "";
$type_message = "";

/* Enregistrer la réservation */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = $_POST["date_reservation"] ?? "";
    $heure = $_POST["heure"] ?? "";

    $id_utilisateur = $_SESSION["utilisateur"]["id"];

    /* Vérifier que les champs sont remplis */
    if (empty($date) || empty($heure)) {

        $message = "Veuillez remplir tous les champs.";
        $type_message = "erreur";

    } else {

        /* Vérifier si le créneau est déjà réservé */
        $verification = $pdo->prepare(
            "SELECT id
             FROM reservations
             WHERE id_terrain = ?
             AND date_reservation = ?
             AND heure = ?"
        );

        $verification->execute([
            $id_terrain,
            $date,
            $heure
        ]);

        if ($verification->fetch()) {

            $message = "Ce créneau est déjà réservé.";
            $type_message = "erreur";

        } else {

            /* Ajouter la réservation */
            $sql = "INSERT INTO reservations
                    (id_utilisateur, id_terrain, date_reservation, heure)
                    VALUES (?, ?, ?, ?)";

            $requete = $pdo->prepare($sql);

            if ($requete->execute([
                $id_utilisateur,
                $id_terrain,
                $date,
                $heure
            ])) {

                $message = "Réservation effectuée avec succès.";
                $type_message = "succes";

            } else {

                $message = "Erreur lors de la réservation.";
                $type_message = "erreur";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Réserver un terrain</title>



    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #172033;
        }

        .reservation-container {
            max-width: 650px;
            margin: 50px auto;
            padding: 20px;
        }

        .reservation-box {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #168c3a;
            margin-bottom: 10px;
        }

        .terrain-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .terrain-info p {
            margin: 8px 0;
        }

        .price {
            color: #168c3a;
            font-weight: bold;
            font-size: 18px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5d5d5;
            border-radius: 9px;
            font-size: 15px;
            background: white;
            box-sizing: border-box;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #168c3a;
        }

        button {
            width: 100%;
            margin-top: 30px;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #168c3a;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #11732f;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .succes {
            background: #d9f5df;
            color: #16752d;
        }

        .erreur {
            background: #ffe0e0;
            color: #b00000;
        }

        .retour {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #168c3a;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="reservation-container">

    <div class="reservation-box">

        <h1>Réserver un terrain</h1>

        <div class="terrain-info">

            <p>
                <strong>
                    <?= htmlspecialchars($terrain["nom"]); ?>
                </strong>
            </p>

            <p>
                Sport :
                <?= htmlspecialchars($terrain["sport"]); ?>
            </p>

            <p class="price">
                <?= htmlspecialchars($terrain["prix"]); ?> FCFA / heure
            </p>

        </div>

        <?php if (!empty($message)): ?>

            <div class="message <?= $type_message ?>">
                <?= htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label for="date_reservation">
                Date de réservation
            </label>

            <input
                type="date"
                name="date_reservation"
                id="date_reservation"
                min="<?= date('Y-m-d'); ?>"
                required
            >

            <label for="heure">
                Choisir une heure
            </label>

            <select name="heure" id="heure" required>

                <option value="">
                    -- Choisir une heure --
                </option>

                <option value="08:00">
                    08:00
                </option>

                <option value="10:00">
                    10:00
                </option>

                <option value="14:00">
                    14:00
                </option>

                <option value="16:00">
                    16:00
                </option>

                <option value="18:00">
                    18:00
                </option>

                <option value="20:00">
                    20:00
                </option>

            </select>

            <button type="submit">
                Confirmer la réservation
            </button>

        </form>

        <a href="terrains.php" class="retour">
            ← Retour aux terrains
        </a>

    </div>

</div>

</body>

</html>