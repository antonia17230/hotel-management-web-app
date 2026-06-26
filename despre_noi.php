<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Despre noi - Hotel Elegance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=99">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="about-page">
    <div class="about-card">

        <h1 class="luxury-title text-center mb-2">Despre Hotel Elegance</h1>
        <p class="text-center text-muted mb-5">
            O experiență modernă de rezervare, confort și rafinament.
        </p>

        <div class="about-section mb-5">
            <h2>Povestea noastră</h2>
            <p>
                Hotel Elegance este un concept modern creat pentru a oferi o experiență completă de rezervare online.
                Proiectul îmbină tehnologia cu designul elegant și simplitatea, oferind utilizatorilor o platformă
                intuitivă, rapidă și eficientă.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="about-box">
                    <div class="about-icon">★</div>
                    <h5>Servicii Premium</h5>
                    <p>Confort și calitate la cele mai înalte standarde.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-box">
                    <div class="about-icon">⌁</div>
                    <h5>Rezervare rapidă</h5>
                    <p>Rezervă ușor, fără pași complicați.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-box">
                    <div class="about-icon">◆</div>
                    <h5>Securitate</h5>
                    <p>Datele utilizatorilor sunt gestionate sigur.</p>
                </div>
            </div>
        </div>

        <h2 class="text-center luxury-title mb-4">Echipa noastră</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="team-card p-4 text-center">
                    <h5>Manager</h5>
                    <p>Coordonează activitatea hotelului și experiența clienților.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="team-card p-4 text-center">
                    <h5>IT & Sistem</h5>
                    <p>Asigură funcționarea platformei de rezervări.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="team-card p-4 text-center">
                    <h5>Recepție</h5>
                    <p>Oferă suport și ajutor clienților în timp real.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>