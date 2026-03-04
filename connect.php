<?php
$host="localhost";
$utilsateur="root";
$motdepasse="";
$base_de_donnees="crud";
//on se connecte à la base de données
$connexion=mysqli_connect($host, $utilsateur, $motdepasse, $base_de_donnees);
//Verifions la connexion
if(!$connexion)
{
    die("Connexion échouée: " . mysqli_connect_error());
}
?>