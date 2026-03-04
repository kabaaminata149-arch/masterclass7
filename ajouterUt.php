<?php
if(isset($_POST["envoyer"])) {
    if(isset($_POST["Username"]) && isset($_POST["email"]) && 
       $_POST["Username"] != "" && $_POST["email"] != "") {
        
        include "connect.php";
        extract($_POST);
        $sql = "INSERT INTO utilisateur (utilisateur_nom, email) VALUES ('$Username', '$email')";
        
        if(mysqli_query($connexion, $sql)) {
            header("Location: showUt.php");
        } else {
            header("Location: ajouterUt.php?message=Erreur lors de l'ajout");
        }
        
    } else {
        header("Location: ajouterUt.php?message=Veuillez remplir tous les champs");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php if(isset($_GET["message"])) { ?>
            <p style="color:red"><?php echo $_GET["message"]; ?></p>
        <?php } ?>

        <form action="ajouterUt.php" method="POST">
            <h1>Ajouter un utilisateur</h1>
            <input type="text" name="Username" placeholder="Nom utilisateur">
            <input type="email" name="email" placeholder="Email">
            <input type="submit" value="Ajouter" name="envoyer">
            <a class="link back" href="showUt.php">Annuler</a>
        </form>
    </main>
</body>
</html>