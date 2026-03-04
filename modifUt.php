<?php
include "connect.php";

$utilisateur_id = $_GET["id"];

$sql = "SELECT * FROM utilisateur WHERE utilisateur_id='" . $utilisateur_id . "'";
$resultat = mysqli_query($connexion, $sql);
$row = mysqli_fetch_assoc($resultat);

if(isset($_POST["send"])) {
    $nom = $_POST["Username"];
    $email = $_POST["email"];
    
    $sqlUpdate = "UPDATE utilisateur SET utilisateur_nom='$nom', email='$email' WHERE utilisateur_id='$utilisateur_id'";
    
    if(mysqli_query($connexion, $sqlUpdate)) {
        header("Location: showUt.php");
        exit();
    } else {
        header("Location: modifUt.php?id=$utilisateur_id&message=Erreur lors de la modification");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php if(isset($_GET["message"])) { ?>
            <p style="color:red"><?php echo $_GET["message"]; ?></p>
        <?php } ?>

        <form action="modifUt.php?id=<?php echo $utilisateur_id; ?>" method="POST">
            <h1>Modifier un utilisateur</h1>
            <input type="text" name="Username" value="<?php echo $row['utilisateur_nom']; ?>" placeholder="Nom utilisateur">
            <input type="email" name="email" value="<?php echo $row['email']; ?>" placeholder="Email">
            <input type="submit" value="Modifier" name="send">
            <a class="link back" href="showUt.php">Annuler</a>
        </form>
    </main>
</body>
</html>