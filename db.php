<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "rekenmachine";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connectie mislukt: " . $conn->connect_error);
}

?>