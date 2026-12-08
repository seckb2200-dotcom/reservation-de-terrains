<?php
session_start();
include '..connexion_db.php';


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {
    header("Location: connexion.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $sport = $_POST["sport"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];

    // Ajout du terrain dans la base de données
    $sql = "INSERT INTO terrains 
            (nom, sport, description, prix)
            VALUES (?, ?, ?, ?)";

    $requete = $pdo->prepare($sql);

    if ($requete->execute([
        $nom,
        $sport,
        $description,
        $prix
    ])) {

        $message = "Terrain ajouté avec succès.";

    } else {

        $message = "Erreur lors de l'ajout du terrain.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un terrain</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>

<body>

<header>

<h2>Administration - Terrains</h2>

<a href="dashboard.php">Retour</a>

</header>


<section>

<div class="form-container">

<h2>Ajouter un nouveau terrain</h2>


<?php
if (!empty($message)) {
    echo "<p style='color:green;'>$message</p>";
}
?>


<form method="POST">


<label>Nom du terrain</label>
<input type="text" name="nom" placeholder="Ex: Terrain Central" required>


<label>Type de sport</label>

<select name="sport" required>

<option value="">Choisir un sport</option>
<option value="Football">Football</option>
<option value="Basketball">Basketball</option>
<option value="Tennis">Tennis</option>


</select>


<label>Description</label>

<textarea name="description" rows="5"
placeholder="Description du terrain..." required></textarea>


<label>Prix par heure (FCFA)</label>

<input type="number" name="prix" required>


<button type="submit">
Ajouter le terrain
</button>


</form>

</div>

</section>


<footer>
<p>
© 2026 SportRéservation
</p>
</footer>


</body>
</html>