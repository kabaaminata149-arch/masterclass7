<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="container">
            <a class="link" href="ajouterUt.php">Ajouter un utilisateur</a>
        </div>
<table>
    <thead>
 <?php
include "connect.php";

$sql = "SELECT * FROM utilisateur";
$resultat = mysqli_query($connexion, $sql);

if(mysqli_num_rows($resultat) > 0) {
?>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while($row = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                <td>".$row["utilisateur_nom"]."</td>
                <td>".$row["email"]."</td>
                <td><a class='link' href='modifUt.php?id=".$row["utilisateur_id"]."'>Modifier</a></td>
                <td><a class='link' href='supprUt.php?id=".$row["utilisateur_id"]."'>Supprimer</a></td>
            </tr>";
        }
        } else {
                    echo "<tr><td colspan='4' style='text-align:center'>Aucun utilisateur trouvé.</td></tr>";
                }
?>
    </tbody>


        <tr>
            <td>Nom</td>
            <td>Email</td>
            <td><a class="link" href="modifUt.php">Modifier</a><img src="write.png" alt=""></td>
            <td><a class="link" href="supprUt.php">Supprimer</a><img src="remove.png" alt=""></td>
        </tr>
    </tbody>
</table>
    </main>
</body>
</html>