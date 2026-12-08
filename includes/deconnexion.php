
<?php

session_start();

// Supprimer toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Rediriger vers la page de connexion
header("Location: /reservation_terrains/pages/connexion.php");
exit;
?>


