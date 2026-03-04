 <?php
 $utilisateur_id=$_GET["id"];
 include "connect.php";
 $sql="DELETE FROM utilisateur WHERE utilisateur_id='$utilisateur_id'";
 if(mysqli_query($connexion, $sql)) {
    header("Location: showUt.php?message=Utilisateur supprimé avec succès");
 } else {
    header("Location:showUt.php?message=Erreur lors de la suppression de l'utilisateur");

 }
 ?>