<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<?php include 'navbar.php'; ?>


<div class="container mt-5 text-center">

    <h1>Bun venit, <?= $_SESSION['username'] ?> 👋</h1>

    <div class="mt-5">

        <a href="camere.php" class="btn btn-primary btn-lg m-2">
            Rezervă o cameră
        </a>

        <a href="rezervarile_mele.php" class="btn btn-success btn-lg m-2">
            Rezervările mele
        </a>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>