<?php
session_start();
include 'db.php';
/** @var PDO $conn */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: rezervarile_mele.php");
    exit;
}

$id = $_GET['id'];
$userID = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'client';

if ($role == 'staff') {
    $stmt = $conn->prepare("DELETE FROM rezervari WHERE rezervariID = ?");
    $stmt->execute([$id]);

    header("Location: rezervari.php");
    exit;
} else {
    $stmt = $conn->prepare("
        DELETE r FROM rezervari r
        JOIN clienti c ON r.clientID = c.clientID
        WHERE r.rezervariID = ?
        AND c.user_id = ?
    ");
    $stmt->execute([$id, $userID]);

    header("Location: rezervarile_mele.php");
    exit;
}
?>