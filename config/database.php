<?php

$host = "localhost";
$dbname = "ecommerce_mvc";
$username = "root";
$password = "";

try {

    $pdo = new PDO("mysql:host=localhost;dbname=ecommerce_mvc;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
