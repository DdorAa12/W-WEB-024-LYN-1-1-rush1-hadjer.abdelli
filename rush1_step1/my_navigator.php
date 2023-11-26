<?php
$email = $_POST["email"];
$password = $_POST["pass"]; 
$sexe = $_POST["sexe"];
$civilite = $_POST["civilite"];
$nom = $_POST["nom"];
$tel = $_POST["tel"];
$date = $_POST["datedenaissance"];
$hobbies= $_POST["hobbies"];


echo $email . PHP_EOL;
echo $password . PHP_EOL;
echo $sexe . PHP_EOL; 
echo $civilite . PHP_EOL;
echo $nom . PHP_EOL;
echo $tel . PHP_EOL;
echo $date . PHP_EOL;
echo $hobbies;
