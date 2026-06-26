<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Personal Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<style>
    body {
        background: linear-gradient(135deg, #f8f5f0, #efe7dc);
        padding-top: 110px;
        min-height: 100vh;
    }

    .staff-page {
        min-height: calc(100vh - 110px);
        padding: 50px 20px;
    }

    .staff-card-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        background: rgba(255,255,255,0.96);
        border-radius: 32px;
        padding: 50px;
        box-shadow: 0 18px 45px rgba(47,36,29,0.14);
        border: 1px solid rgba(214,181,109,0.20);
    }

    .staff-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3rem;
        color: #3d3128;
        text-align: center;
        margin-bottom: 40px;
    }

    .card-option {
        background: #fcfaf7;
        border-radius: 26px;
        padding: 30px;
        height: 100%;
        text-align: center;
        border: 1px solid rgba(214,181,109,0.18);
        box-shadow: 0 10px 25px rgba(47,36,29,0.07);
        transition: 0.3s;
    }

    .card-option:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 35px rgba(47,36,29,0.12);
    }

    .card-icon {
        font-size: 42px;
        margin-bottom: 15px;
    }

    .card-option h5 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.7rem;
        color: #3d3128;
    }

    .staff-btn {
        display: block;
        width: 100%;
        margin-top: 20px;
        background: linear-gradient(135deg,#e7d2ae,#d6b56d);
        color: #3d3128;
        border: none;
        border-radius: 999px;
        padding: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .staff-btn:hover {
        color: #3d3128;
        transform: translateY(-2px);
    }

    .staff-footer {
        text-align: center;
        padding: 18px;
        color: #5f5148;
    }
</style>
<body>

<?php include 'navbar.php'; ?>

<div class="staff-page">
    <div class="staff-card-wrapper">

        <h1 class="staff-title">Dashboard Personal Hotel</h1>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-option">
                    <div class="card-icon">👥</div>
                    <h5>Vezi Clienți</h5>
                    <p>Administrează toți clienții înregistrați.</p>
                    <a href="clienti.php" class="staff-btn">Accesează</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-option">
                    <div class="card-icon">📅</div>
                    <h5>Vezi Rezervări</h5>
                    <p>Gestionare rezervări active și viitoare.</p>
                    <a href="rezervari.php" class="staff-btn">Accesează</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-option">
                    <div class="card-icon">➕</div>
                    <h5>Fă o Rezervare</h5>
                    <p>Rezervă rapid o cameră pentru un client.</p>
                    <a href="pasul_1.php" class="staff-btn">Accesează</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-option">
                    <div class="card-icon">📚</div>
                    <h5>Istoric Clienți</h5>
                    <p>Vezi toate rezervările finalizate.</p>
                    <a href="clienti_istoric.php" class="staff-btn">Accesează</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-option">
                    <div class="card-icon">📩</div>
                    <h5>Mesaje Contact</h5>
                    <p>Vezi mesajele trimise de clienți.</p>
                    <a href="mesaje.php" class="staff-btn">Accesează</a>
                </div>
            </div>

        </div>

    </div>
</div>

<footer class="staff-footer">
    © <?= date('Y'); ?> Hotel Staff Dashboard
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>