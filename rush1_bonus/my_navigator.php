<?php
session_start();
include("db_connect.php");
$sexe = $_POST['sexe'];
$civilite = $_POST['civilite'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$password = $_POST['password'];
$md5_password = md5($password);
$website = $_POST['website'];
$field = $_POST['field'];
$hobbies = $_POST['hobbies'];
echo $login;
