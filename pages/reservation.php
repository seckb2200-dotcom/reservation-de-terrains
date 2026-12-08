
<?php

session_start();

/* Vérifier si l'utilisateur est connecté */
if (!isset($_SESSION["utilisateur"])) {
    header("Location: connexion.php");
    exit();
}

/* Rediriger vers la liste des terrains */
header("Location: terrains.php");
exit();

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Réserver un terrain</title>
  

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #172033;
        }

        nav {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 25px;
            padding: 0 8%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        nav a {
            text-decoration: none;
            color: #172033;
            font-weight: 600;
        }

        nav a:hover {
            color: #168c3a;
        }

        .container {
            max-width: 650px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .reservation-box {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
            color: #168c3a;
        }

        .description {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select,
        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d5d5d5;
            border-radius: 9px;
            font-size: 15px;
            background: white;
        }

        select:focus,
        input:focus {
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

        .retour {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #168c3a;
            text-decoration: none;
        }
    </style>
</head>

<body>

<nav>
    <a href="index.php">Accueil</a>
    <a href="reservation.php">Réserver un terrain</a>
    <a href="connexion.php">Mon espace</a>
    <a href="auth/deconnexion.php">Déconnexion</a>
</nav>

<div class="container">

    <div class="reservation-box">

        <h1>Réserver un terrain</h1>

        <p class="description">
            Choisissez votre terrain, votre date et votre heure.
        </p>

        <form action="traitement_reservation.php" method="POST">

            <label for="terrain">
                Choisir un terrain
            </label>

            <select name="terrain" id="terrain" required>

                <option value="">
                    -- Choisir un terrain --
                </option>

                <option value="Football">
                    Terrain de Football
                </option>

                <option value="Basketball">
                    Terrain de Basketball
                </option>

                <option value="Tennis">
                    Terrain de Tennis
                </option>

                <option value="Padel">
                    Terrain de Padel
                </option>

            </select>


            <label for="date">
                Date de réservation
            </label>

            <input
                type="date"
                name="date"
                id="date"
                required
            >


            <label for="heure">
                Heure
            </label>

            <input
                type="time"
                name="heure"
                id="heure"
                required
            >


            <button type="submit">
                Confirmer la réservation
            </button>

        </form>

        <a href="index.php" class="retour">
            ← Retour à l'accueil
        </a>

    </div>

</div>

</body>
</html>