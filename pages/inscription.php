<?php

session_start();

require_once __DIR__ . '/../includes/connexion_db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";
    $confirmation_mot_de_passe = $_POST["confirmation_mot_de_passe"] ?? "";

    // Vérifier les champs
    if (
        empty($nom) ||
        empty($prenom) ||
        empty($email) ||
        empty($telephone) ||
        empty($mot_de_passe) ||
        empty($confirmation_mot_de_passe)
    ) {
        $_SESSION["erreur"] = "Veuillez remplir tous les champs.";
        header("Location: inscription.php");
        exit();
    }

    // Vérifier l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["erreur"] = "Adresse e-mail invalide.";
        header("Location: inscription.php");
        exit();
    }

    // Vérifier les mots de passe
    if ($mot_de_passe !== $confirmation_mot_de_passe) {
        $_SESSION["erreur"] = "Les mots de passe ne correspondent pas.";
        header("Location: inscription.php");
        exit();
    }

    // Vérifier si l'email existe déjà
    $requete = $pdo->prepare(
        "SELECT id FROM utilisateurs WHERE email = ?"
    );

    $requete->execute([$email]);

    if ($requete->fetch()) {
        $_SESSION["erreur"] = "Cette adresse e-mail est déjà utilisée.";
        header("Location: inscription.php");
        exit();
    }

    // Hacher le mot de passe
    $motDePasseHash = password_hash(
        $mot_de_passe,
        PASSWORD_DEFAULT
    );

    try {

        // Enregistrer l'utilisateur
        $requete = $pdo->prepare("
            INSERT INTO utilisateurs
            (nom, prenom, email, telephone, mot_de_passe)
            VALUES (?, ?, ?, ?, ?)
        ");

        $requete->execute([
            $nom,
            $prenom,
            $email,
            $telephone,
            $motDePasseHash
        ]);

        $_SESSION["success"] =
            "Inscription réussie. Vous pouvez maintenant vous connecter.";

        header("Location: connexion.php");
        exit();

    } catch (PDOException $e) {

        $_SESSION["erreur"] =
            "Erreur lors de l'inscription : " . $e->getMessage();

        header("Location: inscription.php");
        exit();
    }
}

?>

<!DOCTYPE html>

<html lang="fr">

<head>


<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Inscription</title>


<style>

    /* =========================
       STYLE GENERAL
    ========================= */

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(
            135deg,
            #e3f2fd,
            #f4f6f8
        );
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }


    /* =========================
       FORMULAIRE
    ========================= */

    .inscription-container {
        width: 90%;
        max-width: 500px;
        background: white;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }


    /* =========================
       TITRE
    ========================= */

    .inscription-container h1 {
        text-align: center;
        color: #0d47a1;
        margin-bottom: 10px;
    }

    .inscription-container .description {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }


    /* =========================
       CHAMPS
    ========================= */

    .inscription-container input {
        display: block;
        width: 100%;
        padding: 14px;
        margin-bottom: 16px;

        border: 1px solid #ccc;
        border-radius: 8px;

        font-size: 16px;

        outline: none;

        transition: 0.3s;
    }

    .inscription-container input:focus {
        border-color: #1976d2;

        box-shadow:
            0 0 6px
            rgba(25, 118, 210, 0.3);
    }


    /* =========================
       BOUTON
    ========================= */

    .inscription-container button {
        width: 100%;
        padding: 14px;

        background-color: #1976d2;

        color: white;

        border: none;

        border-radius: 8px;

        font-size: 17px;

        font-weight: bold;

        cursor: pointer;

        transition: 0.3s;
    }

    .inscription-container button:hover {
        background-color: #0d47a1;
    }


    /* =========================
       MESSAGES
    ========================= */

    .message-erreur {
        background-color: #ffebee;

        color: #c62828;

        border: 1px solid #ef9a9a;

        padding: 12px;

        margin-bottom: 20px;

        border-radius: 7px;

        text-align: center;
    }


    /* =========================
       LIEN CONNEXION
    ========================= */

    .connexion-link {
        text-align: center;

        margin-top: 22px;

        color: #555;
    }

    .connexion-link a {
        color: #1976d2;

        text-decoration: none;

        font-weight: bold;
    }

    .connexion-link a:hover {
        text-decoration: underline;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 600px) {

        .inscription-container {
            padding: 25px;
        }

        .inscription-container h1 {
            font-size: 26px;
        }

        .inscription-container input {
            font-size: 15px;
        }

        .inscription-container button {
            font-size: 16px;
        }
    }

</style>

</head>

<body>

<div class="inscription-container">


<h1>Créer un compte</h1>

<p class="description">
    Inscrivez-vous pour réserver votre terrain.
</p>


<?php

if (isset($_SESSION["erreur"])) {

    echo '<div class="message-erreur">' .
         htmlspecialchars($_SESSION["erreur"]) .
         '</div>';

    unset($_SESSION["erreur"]);
}

?>


<form method="post" action="inscription.php">

    <input
        type="text"
        name="nom"
        placeholder="NOM"
        required
    >

    <input
        type="text"
        name="prenom"
        placeholder="PRÉNOM"
        required
    >

    <input
        type="email"
        name="email"
        placeholder="EMAIL"
        required
    >

    <input
        type="text"
        name="telephone"
        placeholder="TÉLÉPHONE"
        required
    >

    <input
        type="password"
        name="mot_de_passe"
        placeholder="MOT DE PASSE"
        required
    >

    <input
        type="password"
        name="confirmation_mot_de_passe"
        placeholder="CONFIRMER LE MOT DE PASSE"
        required
    >

    <button type="submit">
        S'inscrire
    </button>

</form>


<p class="connexion-link">

    Vous avez déjà un compte ?

    <a href="connexion.php">
        Se connecter
    </a>

</p>
```

</div>

</body>

</html>
