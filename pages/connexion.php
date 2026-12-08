
<?php

session_start();

require '../includes/connexion_db.php';

$message = "";

// Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    // Rechercher l'utilisateur dans la base de données
    $sql = "SELECT * FROM utilisateurs WHERE email = ?";

    $requete = $pdo->prepare($sql);
    $requete->execute([$email]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    // Vérifier si l'utilisateur existe
    if ($utilisateur) {

        // Vérifier le mot de passe
        if (password_verify($mot_de_passe, $utilisateur["mot_de_passe"])) {

            // Créer la session de l'utilisateur
            $_SESSION["utilisateur"] = [
                "id" => $utilisateur["id"],
                "nom" => $utilisateur["nom"],
                "prenom" => $utilisateur["prenom"],
                "email" => $utilisateur["email"],
                "telephone" => $utilisateur["telephone"]
            ];

            // Redirection vers l'accueil
            header("Location: /reservation_terrains/index.php");
            exit();

        } else {

            $message = "Mot de passe incorrect.";

        }

    } else {

        $message = "Aucun compte ne correspond à cette adresse email.";

    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - SportRéservation</title>



</head>

<body>

<header>

    <h2>SportRéservation</h2>

</header>

<div class="form-container">

    <h2>Connexion</h2>

    <?php if (!empty($message)): ?>

        <p style="color: red;">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <form method="POST" action="">

        <label for="email">
            Email
        </label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="EMAIL"
            required
        >

        <label for="mot_de_passe">
            Mot de passe
        </label>

        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            placeholder="MOT DE PASSE"
            required
        >

        <button type="submit">
            Se connecter
        </button>

    </form>

    <p>
        Vous n'avez pas encore de compte ?

        <a href="/reservation_terrains/pages/inscription.php">
            Inscrivez-vous
        </a>
    </p>

</div>

<footer>

    <p>
        © 2026 SportRéservation
    </p>

</footer>

</body>

</html>

