<?php
require_once('connexion.php');

if (isset($_GET["email"]) && isset($_GET["password"])) {
    $email = $_GET["email"];
    $password = $_GET["password"];

    echo "<h1> </h1>Email : " . $email;
    echo "<br>Password : " . $password;
}
?>