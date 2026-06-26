<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("UPDATE mesaje_contact SET status = 'citit' WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: mesaje.php");
exit;
?>
