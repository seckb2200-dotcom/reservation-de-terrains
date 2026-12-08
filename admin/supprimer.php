<?php
session_start();
require '../includes/connexion_db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {
    header("Location: connexion.php");
    exit();
}


// Vérifier si l'identifiant existe
if (!isset($_GET["id"])) {
    header("Location: liste.php");
    exit();
}


$id = $_GET["id"];


// Supprimer le terrain
$sql = "DELETE FROM terrains WHERE id = ?";

$requete = $pdo->prepare($sql);


if ($requete->execute([$id])) {

    $_SESSION["success"] = "Terrain supprimé avec succès.";

} else {

    $_SESSION["erreur"] = "Erreur lors de la suppression.";

}


// Retour vers la liste des terrains
header("Location: liste.php");
exit();

?>