<?php
session_start();
include '../includes/connexion_db.php';
include '../includes/fonction.php';
include '../includes/header.php';


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur"])) {
    header("Location: connexion.php");
    exit();
}

// Vérifier l'identifiant du terrain
if (!isset($_GET["id"])) {
    header("Location: liste.php");
    exit();
}

$id = $_GET["id"];


// Récupérer les informations du terrain
$sql = "SELECT * FROM terrains WHERE id = ?";
$requete = $pdo->prepare($sql);
$requete->execute([$id]);

$terrain = $requete->fetch(PDO::FETCH_ASSOC);


if (!$terrain) {
    echo "Terrain introuvable.";
    exit();
}


// Modification du terrain
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $sport = $_POST["sport"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];


    $sql = "UPDATE terrains SET 
            nom = ?,
            sport = ?,
            description = ?,
            prix = ?
            WHERE id = ?";


    $requete = $pdo->prepare($sql);


    if ($requete->execute([
        $nom,
        $sport,
        $description,
        $prix,
        $id
    ])) {

        $_SESSION["success"] = "Terrain modifié avec succès.";

        header("Location: liste.php");
        exit();

    } else {

        $_SESSION["erreur"] = "Erreur lors de la modification.";
    }

}

?>


<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<title>Modifier un terrain</title>
<link rel="stylesheet" href="assets/styles.css">

</head>


<body>


<header>

<h2>Modifier un terrain</h2>

<a href="liste.php">Retour</a>

</header>



<section>


<div class="form-container">


<h2>Modification du terrain</h2>


<form method="POST">


<label>Nom du terrain</label>

<input 
type="text" 
name="nom" 
value="<?= htmlspecialchars($terrain['nom']); ?>"
required>



<label>Type de sport</label>

<select name="sport" required>

<option value="Football" 
<?= $terrain['sport']=="Football" ? "selected":""; ?>>
Football
</option>

<option value="Basketball"
<?= $terrain['sport']=="Basketball" ? "selected":""; ?>>
Basketball
</option>

<option value="Tennis"
<?= $terrain['sport']=="Tennis" ? "selected":""; ?>>
Tennis
</option>

<option value="Volleyball"
<?= $terrain['sport']=="Volleyball" ? "selected":""; ?>>
Volleyball
</option>

</select>



<label>Description</label>

<textarea name="description" required><?= 
htmlspecialchars($terrain['description']); 
?></textarea>



<label>Prix par heure (FCFA)</label>

<input 
type="number" 
name="prix" 
value="<?= $terrain['prix']; ?>"
required>



<button type="submit">
Enregistrer les modifications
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
<?php
include '../includes/footer.php';