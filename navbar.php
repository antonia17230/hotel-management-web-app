<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Hotel Elegance</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'staff') { ?>

                    <li class="nav-item"><a class="nav-link" href="staff_dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="clienti.php">Clienți</a></li>
                    <li class="nav-item"><a class="nav-link" href="rezervari.php">Rezervări</a></li>
                    <li class="nav-item"><a class="nav-link" href="clienti_istoric.php">Istoric</a></li>
                    <li class="nav-item"><a class="nav-link" href="mesaje.php">Mesaje</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn luxury-btn" href="logout.php">Logout</a>
                    </li>

                <?php } elseif (isset($_SESSION['user_id'])) { ?>

                    <li class="nav-item"><a class="nav-link" href="index.php">Acasă</a></li>
                    <li class="nav-item"><a class="nav-link" href="rezervarile_mele.php">Rezervările mele</a></li>
                    <li class="nav-item"><a class="nav-link" href="despre_noi.php">Despre noi</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="profil_client.php">Profilul meu</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn luxury-btn" href="logout.php">Logout</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item"><a class="nav-link" href="index.php">Acasă</a></li>
                    <li class="nav-item"><a class="nav-link" href="despre_noi.php">Despre noi</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn luxury-btn" href="login.php">Login</a>
                    </li>

                <?php } ?>

            </ul>
        </div>
    </div>
</nav>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>

    .custom-navbar {
        background: rgba(255,255,255,0.82);
        backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(215,190,150,0.18);
        padding: 16px 0;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    }

    .navbar-brand {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #4d3d32 !important;
        letter-spacing: 1px;
    }

    .navbar-nav {
        align-items: center;
        gap: 8px;
    }

    .nav-link {
        font-family: 'Inter', sans-serif;
        color: #5f5148 !important;
        font-weight: 500;
        font-size: 1rem;
        padding: 10px 18px !important;
        border-radius: 999px;
        transition: 0.3s;
    }

    .nav-link:hover {
        background: rgba(215,190,150,0.18);
        color: #3d3128 !important;
        transform: translateY(-2px);
    }

    .luxury-btn {
        background: linear-gradient(135deg, #e7d2ae, #d6b56d);
        border: none;
        color: #4b4038 !important;
        font-weight: 600;
        border-radius: 999px;
        padding: 10px 22px !important;
        transition: 0.3s;
    }

    .luxury-btn:hover {
        background: linear-gradient(135deg, #d6b56d, #e7d2ae);
        transform: translateY(-2px);
    }

    .navbar-toggler {
        border: none;
    }

</style>