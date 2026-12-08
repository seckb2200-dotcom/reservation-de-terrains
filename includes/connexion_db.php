<?php

$db_server= "localhost";
$db_user= "root";
$db_password= "";
$db_name= "reservation_terrains";

$pdo = new PDO("mysql:host=$db_server;dbname=$db_name;charset=utf8", $db_user, $db_password);
if (!$pdo) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}