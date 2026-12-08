
<?php

session_start();

require '../includes/connexion_db.php';


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {
    header("Location: /reservation_terrains/pages/connexion.php");
    exit();
}


// Récupérer l'id de l'utilisateur
$id_utilisateur = $_SESSION["utilisateur"]["id"];

$message = "";


// Récupérer les informations de l'utilisateur
$sql = "SELECT * FROM utilisateurs WHERE id = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$id_utilisateur]);

$utilisateur = $requete->fetch(PDO::FETCH_ASSOC);


// Vérifier si l'utilisateur existe
if (!$utilisateur) {
    echo "Utilisateur introuvable.";
    exit();
}


// Modifier le profil
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $telephone = trim($_POST["telephone"]);


    $sql = "UPDATE utilisateurs SET
            nom = ?,
            prenom = ?,
            email = ?,
            telephone = ?
            WHERE id = ?";


    $requete = $pdo->prepare($sql);


    if ($requete->execute([
        $nom,
        $prenom,
        $email,
        $telephone,
        $id_utilisateur
    ])) {

        $message = "Profil mis à jour avec succès.";

        // Mettre à jour la session
        $_SESSION["utilisateur"]["nom"] = $nom;
        $_SESSION["utilisateur"]["prenom"] = $prenom;
        $_SESSION["utilisateur"]["email"] = $email;
        $_SESSION["utilisateur"]["telephone"] = $telephone;


        // Mettre également à jour les données affichées
        $utilisateur["nom"] = $nom;
        $utilisateur["prenom"] = $prenom;
        $utilisateur["email"] = $email;
        $utilisateur["telephone"] = $telephone;

    } else {

        $message = "Erreur lors de la modification.";
    }
}

?>


<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon profil - SportRéservation</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
            min-height: 100vh;
        }


        /* =========================
           MENU
        ========================= */

        header {
            background: #0d6efd;
            padding: 20px 50px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        }


        header h2 {
            color: white;
            font-size: 25px;
        }


        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }


        nav a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }


        nav a:hover {
            color: #dbe9ff;
            text-decoration: underline;
        }


        /* =========================
           CONTENU
        ========================= */

        section {
            display: flex;
            justify-content: center;
            align-items: center;

            padding: 60px 20px;
        }


        .form-container {
            background: white;

            width: 100%;
            max-width: 550px;

            padding: 40px;

            border-radius: 12px;

            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.10);
        }


        .form-container h2 {
            text-align: center;

            color: #0d6efd;

            margin-bottom: 30px;

            font-size: 30px;
        }


        /* =========================
           MESSAGE
        ========================= */

        .message-success {
            background: #d1e7dd;
            color: #0f5132;

            padding: 12px 15px;

            border-radius: 6px;

            margin-bottom: 20px;

            text-align: center;
        }


        /* =========================
           FORMULAIRE
        ========================= */

        form {
            display: flex;
            flex-direction: column;
        }


        form label {
            font-weight: bold;

            margin-bottom: 8px;

            color: #333;
        }


        form input {
            width: 100%;

            padding: 13px 15px;

            margin-bottom: 20px;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 16px;

            outline: none;

            transition: 0.3s;
        }


        form input:focus {
            border-color: #0d6efd;

            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }


        /* =========================
           BOUTON
        ========================= */

        form button {
            background: #0d6efd;

            color: white;

            border: none;

            padding: 14px;

            border-radius: 6px;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;

            margin-top: 5px;
        }


        form button:hover {
            background: #084298;

            transform: translateY(-1px);
        }


        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #222;

            color: white;

            text-align: center;

            padding: 20px;

            margin-top: 20px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            header {
                flex-direction: column;

                gap: 15px;

                padding: 20px;
            }


            nav {
                flex-wrap: wrap;

                justify-content: center;

                gap: 15px;
            }


            section {
                padding: 30px 15px;
            }


            .form-container {
                padding: 25px;
            }

        }

    </style>

</head>


<body>


<!-- =========================
     MENU
========================= -->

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


        <a href="/reservation_terrains/pages/mes_reservations.php">
            Mes réservations
        </a>


        <a href="/reservation_terrains/includes/deconnexion.php">
            Déconnexion
        </a>

    </nav>

</header>



<!-- =========================
     PROFIL
========================= -->

<section>

    <div class="form-container">

        <h2>
            Mon profil
        </h2>


        <?php if (!empty($message)): ?>

            <div class="message-success">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <label for="nom">
                Nom
            </label>


            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                required
            >


            <label for="prenom">
                Prénom
            </label>


            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                required
            >


            <label for="email">
                Email
            </label>


            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($utilisateur['email']) ?>"
                required
            >


            <label for="telephone">
                Téléphone
            </label>


            <input
                type="text"
                id="telephone"
                name="telephone"
                value="<?= htmlspecialchars($utilisateur['telephone']) ?>"
                required
            >


            <button type="submit">
                Modifier mon profil
            </button>


        </form>

    </div>

</section>



<!-- =========================
     FOOTER
========================= -->

<footer>

    <p>
        © 2026 SportRéservation - Tous droits réservés
    </p>

</footer>


</body>

</html>

