<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "yamartech";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname
);

if(!$conn){

    die("Erreur connexion : " . mysqli_connect_error());

}