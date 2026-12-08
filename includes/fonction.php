<?php
include 'connexion_db.php';
include 'header.php';
include 'navbar.php';

// Vérifier si l'utilisateur est connecté
function verifierConnexion()
{
    if (!isset($_SESSION["utilisateur"])) {
        header("Location: index.php");
        exit();
    }
}


// Récupérer l'utilisateur connecté
function utilisateurConnecte()
{
    if (isset($_SESSION["utilisateur"])) {
        return $_SESSION["utilisateur"];
    }

    return null;
}


// Afficher un message d'erreur
function messageErreur()
{
    if (isset($_SESSION["erreur"])) {

        echo "<p class='erreur'>";
        echo $_SESSION["erreur"];
        echo "</p>";

        unset($_SESSION["erreur"]);
    }
}


// Afficher un message de succès
function messageSucces()
{
    if (isset($_SESSION["success"])) {

        echo "<p class='success'>";
        echo $_SESSION["success"];
        echo "</p>";

        unset($_SESSION["success"]);
    }
}


// Sécuriser l'affichage des données
function securiser($donnee)
{
    return htmlspecialchars($donnee, ENT_QUOTES, 'UTF-8');
}


// Vérifier si l'utilisateur est administrateur
function verifierAdmin()
{
    if (
        !isset($_SESSION["utilisateur"]) ||
        $_SESSION["utilisateur"]["role"] != "admin"
    ) {

        header("Location: index.php");
        exit();

    }
}


// Vérifier la disponibilité d'un terrain
function terrainDisponible($pdo, $idTerrain, $date, $heure)
{

    $sql = "
    SELECT id 
    FROM reservations
    WHERE id_terrain = ?
    AND date_reservation = ?
    AND heure = ?
    ";


    $requete = $pdo->prepare($sql);

    $requete->execute([
        $idTerrain,
        $date,
        $heure
    ]);


    if ($requete->rowCount() > 0) {

        return false;

    }


    return true;

}


// Formater le prix
function formatPrix($prix)
{
    return number_format($prix, 0, ',', ' ') . " FCFA";
}


?>