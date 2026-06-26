<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Elegance - Acasă</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap');

        body {
            background: #fdfaf6;
            padding-top: 80px;
            color: #4b4038;
            font-family: 'Inter', sans-serif;
        }

        /* HERO */

        .luxury-hero {
            min-height: 92vh;
            display: flex;
            align-items: center;
            background:
                    linear-gradient(rgba(255,250,245,0.25), rgba(255,250,245,0.25)),
                    url("images/hotel_lobby.jpg") center/cover no-repeat;
        }

        .hero-box {
            max-width: 700px;
            padding: 55px;
            border-radius: 35px;
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .hero-box h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 5.2rem;
            font-weight: 700;
            color: #3f342d;
            line-height: 1;
            letter-spacing: 1px;
        }

        .hero-subtitle {
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #b89b72;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .hero-box p {
            font-size: 1.15rem;
            color: #6e6258;
            line-height: 1.8;
        }

        .hero-wrapper {
            background: transparent;
        }



        /* BUTTONS */

        .btn-gold {
            background: linear-gradient(135deg, #e7d2ae, #d8b98a);
            color: #4b4038;
            border: none;
            border-radius: 999px;
            padding: 15px 34px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(216,185,138,0.3);
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #d8b98a, #e7d2ae);
            color: #4b4038;
        }

        .btn-light-custom {
            border: 1px solid #d8c2a0;
            color: #6b5b4d;
            border-radius: 999px;
            padding: 15px 34px;
            text-decoration: none;
            background: rgba(255,255,255,0.7);
            transition: 0.3s;
        }

        .btn-light-custom:hover {
            background: #f5ebe0;
            color: #4b4038;
        }

        /* CARDS */

        .section-card,
        .location-box {
            background: #fffdfb;
            border-radius: 35px;
            padding: 50px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.06);
            border: 1px solid #f1e4d4;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: #3f342d;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .luxury-list li {
            margin-bottom: 14px;
            font-size: 1.05rem;
            color: #6a5e54;
        }

        /* CAROUSEL */

        .carousel-item img {
            height: 470px;
            object-fit: cover;
            border-radius: 30px;
        }

        /* FEATURE BOXES */

        .feature-card {
            background: #fffdfb;
            border-radius: 28px;
            padding: 35px;
            text-align: center;
            border: 1px solid #f1e4d4;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .feature-card h5 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: #3f342d;
        }

        .feature-card p {
            color: #6e6258;
        }

        /* MAP */

        iframe {
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        /* FOOTER */

        footer {
            background: #f5eee6;
            color: #6e6258;
            border-top: 1px solid #eadac8;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .hero-box {
                padding: 35px;
            }

            .hero-box h1 {
                font-size: 3.4rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

        }

        .luxury-hero .container,
        .custom-navbar .container {
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            padding: 0 15px !important;
        }

        .luxury-hero .hero-box {
            background: rgba(255, 255, 255, 0.68);
            max-width: 620px;
        }

        .custom-navbar {
            background: rgba(255, 250, 243, 0.88) !important;
            backdrop-filter: blur(14px);
        }

        .nav-link {
            color: #5f5148 !important;
        }

        .custom-navbar .navbar-brand {
            color: #5f5148 !important;
        }

    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<header class="luxury-hero">
    <div class="container">
        <div class="hero-box">
            <p class="hero-subtitle">Luxury • Comfort • Elegance</p>
            <h1>Hotel Elegance</h1>
            <p class="mt-3">
                Relaxare, rafinament și servicii moderne într-un spațiu creat pentru confortul fiecărui oaspete.
            </p>

            <div class="mt-4">
                <a href="login.php" class="btn-gold">Rezervă acum</a>
                <a href="despre_noi.php" class="btn-light-custom ms-2">
                    Despre hotel
                </a>
            </div>
        </div>
    </div>
</header>

<section class="container my-5">
    <div class="section-card">
        <div class="row align-items-center g-5">
            <div class="col-md-5">
                <h2 class="section-title">Descoperă rafinamentul Hotel Elegance</h2>
                <p>
                    Hotelul nostru oferă camere elegante, servicii atent organizate și o experiență de rezervare rapidă,
                    intuitivă și modernă.
                </p>

                <ul class="luxury-list">
                    <li>Camere spațioase și amenajate elegant</li>
                    <li>Servicii personalizate pentru fiecare client</li>
                    <li>Restaurant, relaxare și atmosferă premium</li>
                </ul>

                <a href="camere.php" class="btn-gold mt-3">Vezi camerele</a>
            </div>

            <div class="col-md-7">
                <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="images/hotel_recept.jpg" class="d-block w-100" alt="Receptie">
                        </div>
                        <div class="carousel-item">
                            <img src="images/hotel_room.jpg" class="d-block w-100" alt="Camera de hotel">
                        </div>
                        <div class="carousel-item">
                            <img src="images/hotel_pool.jpg" class="d-block w-100" alt="Piscina">
                        </div>
                        <div class="carousel-item">
                            <img src="images/hotel_spa.jpeg" class="d-block w-100" alt="Spa">
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">🛏️</div>
                <h5>Camere elegante</h5>
                <p>Design modern, confort și atmosferă relaxantă.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">🧾</div>
                <h5>Rezervări rapide</h5>
                <p>Proces simplu, factură generată automat și administrare ușoară.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">✨</div>
                <h5>Experiență premium</h5>
                <p>Servicii orientate spre confortul și satisfacția clientului.</p>
            </div>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="location-box">
        <h2 class="text-center section-title mb-4">Locația noastră</h2>

        <div class="row align-items-center g-4">
            <div class="col-md-5">
                <h4>Hotel Elegance</h4>
                <p>Strada Lalelelor nr. 25, Cluj-Napoca</p>
                <p><strong>Telefon:</strong> +40 745 123 456</p>
                <p><strong>Email:</strong> contact@hotelelegance.ro</p>
                <p>
                    Situat într-o zonă liniștită, hotelul oferă acces rapid către centrul orașului,
                    restaurante și principalele atracții turistice.
                </p>
            </div>

            <div class="col-md-7">
                <iframe
                        src="https://www.google.com/maps?q=Cluj-Napoca&output=embed"
                        width="100%"
                        height="360"
                        style="border:0;"
                        loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4">
    <p class="mb-0">&copy; 2026 Hotel Elegance. Toate drepturile rezervate.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>