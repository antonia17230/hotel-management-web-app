<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$dashboardLink = ($_SESSION['role'] == 'staff') ? 'staff_dashboard.php' : 'client_dashboard.php';
$rezervareID = isset($_GET['rezervareID']) ? $_GET['rezervareID'] : null;
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Rezervare Confirmată</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 80vh;">

    <div class="card p-5 shadow-lg text-center success-card">

        <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png"
             alt="Succes"
             width="120"
             class="mb-4 mx-auto">

        <h2 class="text-success fw-bold">Rezervare Confirmată!</h2>

        <p class="mt-3">
            Îți mulțumim pentru rezervare.<br>
            Ne vedem la hotel! 🏨
        </p>

        <?php if ($rezervareID) { ?>
            <a href="factura.php?rezervareID=<?= htmlspecialchars($rezervareID) ?>"
               class="btn btn-success mt-3 w-100">
                🧾 Vezi Factura
            </a>
        <?php } ?>

        <a href="<?= $dashboardLink ?>" class="btn btn-primary mt-3 w-100">
            Înapoi la Dashboard
        </a>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

<script>
    setTimeout(() => {
        confetti({
            particleCount: 300,
            spread: 120,
            origin: { y: 0.6 }
        });
    }, 500);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>