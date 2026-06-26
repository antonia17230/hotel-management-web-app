<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "management_hotelier";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "Conexiune reușită!";
} catch (PDOException $e) {
    die("Eroare la conectare: " . $e->getMessage());
}
?>