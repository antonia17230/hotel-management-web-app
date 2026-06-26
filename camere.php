<?php
session_start();

/** @var mysqli $conn */
// Verifică dacă utilizatorul este autentificat.
// Dacă nu este logat, este trimis către pagina de login.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Conectarea la baza de date
include 'db.php';

// Preluăm toate camerele din baza de date
$camere = [];
$result = $conn->query("SELECT * FROM camere");

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $camere[] = $row;
}

// Returnează mai multe imagini în funcție de tipul camerei
function getImagesForRoomType($tip) {
    switch (strtolower($tip)) {
        case 'single':
            return ['single.jpg', 'single_2.jpg'];

        case 'dubla':
            return ['double_2.jpg', 'double_3.jpg'];

        case 'dubla - pat matrimonial':
            return ['double.jpg', 'double_5.jpg'];

        case 'tripla':
            return ['tripla.jpg', 'tripla_2.jpg'];

        case 'lux':
            return ['lux.jpg', 'lux_2.jpg'];

        default:
            return ['default.jpg'];
    }
}

// Dacă formularul a fost trimis, salvăm datele rezervării în sesiune
// și trecem la pagina unde se completează datele clientului.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cameraID = $_POST['cameraID'];
    $data_cazare = $_POST['data_cazare'];
    $data_decazare = $_POST['data_decazare'];
    $pret_total = $_POST['pret_total'];
    $metoda_plata = $_POST['metoda_plata'];

    $_SESSION['cameraID'] = $cameraID;
    $_SESSION['data_cazare'] = $data_cazare;
    $_SESSION['data_decazare'] = $data_decazare;
    $_SESSION['pret_total'] = $pret_total;
    $_SESSION['metoda_plata'] = $metoda_plata;

    header("Location: formular_client.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezervare Cameră</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=99">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
        }

        .booking-wrapper {
            max-width: 1200px;
            margin: 40px auto;
            background: rgba(255,255,255,0.96);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 18px 45px rgba(47,36,29,0.14);
            border: 1px solid rgba(214,181,109,0.22);
        }

        .booking-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: #3d3128;
            text-align: center;
            margin-bottom: 35px;
        }

        .room-option {
            background: #fffaf5;
            border: 1px solid rgba(214,181,109,0.18);
            border-radius: 24px;
            padding: 14px;
            cursor: pointer;
            transition: 0.3s;
            height: 100%;
            box-shadow: 0 10px 25px rgba(47,36,29,0.08);
        }

        .room-option:hover,
        .room-option.selected {
            border: 2px solid #d6b56d;
            transform: translateY(-6px);
            background: #fff7ea;
        }

        .room-main-image {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 18px;
            margin-bottom: 10px;
        }

        .room-gallery {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .room-gallery img {
            width: 55px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
        }

        .room-option p {
            margin-bottom: 8px;
            color: #5f5148;
        }

        .room-option .fw-bold {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: #3d3128;
        }

        .booking-form-box {
            margin-top: 35px;
            background: #fcfaf7;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(214,181,109,0.16);
        }

        .form-label {
            color: #3d3128;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            padding: 14px;
            border: 1px solid #e4d8c7;
            background: #fffdfa;
        }

        .btn-book {
            background: linear-gradient(135deg, #e7d2ae, #d6b56d);
            border: none;
            color: #3d3128;
            font-weight: 700;
            border-radius: 999px;
            padding: 14px;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-book:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(214,181,109,0.25);
        }
        .room-option .carousel {
            margin-bottom: 12px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 15%;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0,0,0,0.45);
            border-radius: 50%;
            padding: 12px;
        }
    </style>
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="booking-wrapper">
    <h2 class="booking-title">Rezervare Cameră</h2>

    <!-- Formularul de rezervare -->
    <form method="POST">

        <label class="form-label">Tip Cameră</label>

        <!-- Afișarea camerelor din baza de date -->
        <div class="row mb-3">
            <?php foreach ($camere as $camera) {
                $imaginiCamera = getImagesForRoomType($camera['tip']);
            ?>
                <div class="col-md-3 mb-4">
                    <div class="room-option"
                         onclick="selectRoom(
                             <?php echo $camera['cameraID']; ?>,
                             <?php echo $camera['pret_noapte']; ?>,
                             event
                         )">

                        <!-- Carousel cu imaginile camerei -->
                        <div id="carouselCamera<?php echo $camera['cameraID']; ?>" class="carousel slide">
                            <div class="carousel-inner">

                                <?php foreach ($imaginiCamera as $index => $imagine) { ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img class="room-main-image"
                                             src="images/<?php echo $imagine; ?>"
                                             alt="<?php echo htmlspecialchars($camera['tip']); ?>">
                                    </div>
                                <?php } ?>

                            </div>

                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselCamera<?php echo $camera['cameraID']; ?>"
                                    data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselCamera<?php echo $camera['cameraID']; ?>"
                                    data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                        <p class="mt-2 fw-bold">
                            <?php echo htmlspecialchars($camera['tip']); ?>
                        </p>

                        <p>
                            <?php echo $camera['pret_noapte']; ?> RON/noapte
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Câmp ascuns în care se salvează ID-ul camerei selectate -->
        <input type="hidden" name="cameraID" id="roomID">

        <div class="booking-form-box">

            <div class="mb-3">
                <label class="form-label">Preț Total (RON)</label>
                <input type="number" step="0.01" name="pret_total" id="roomPrice" class="form-control" required readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Perioada Sejurului</label>

                <div class="row">
                    <div class="col-md-6">
                        <input type="date" name="data_cazare" id="dataCazare" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <input type="date" name="data_decazare" id="dataDecazare" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Metoda de Plată</label>

                <select name="metoda_plata" class="form-select" required>
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                </select>
            </div>

            <button type="submit" class="btn-book">
                Confirmă Rezervarea
            </button>

        </div>
    </form>
</div>

<script>
    // Reține prețul camerei selectate
    let selectedPrice = 0;

    // Selectează camera și marchează vizual cardul ales
    function selectRoom(cameraID, price, event) {
        document.getElementById('roomID').value = cameraID;
        selectedPrice = price;
        calculateTotalPrice();

        document.querySelectorAll('.room-option').forEach(opt => {
            opt.classList.remove('selected');
        });

        event.currentTarget.classList.add('selected');
    }

    // Calculează prețul total în funcție de numărul de nopți
    function calculateTotalPrice() {
        const dataCazare = document.getElementById('dataCazare').value;
        const dataDecazare = document.getElementById('dataDecazare').value;

        if (dataCazare && dataDecazare) {
            const startDate = new Date(dataCazare);
            const endDate = new Date(dataDecazare);

            const timeDiff = endDate - startDate;
            const numarNopti = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));

            if (numarNopti > 0 && selectedPrice > 0) {
                const totalPrice = selectedPrice * numarNopti;
                document.getElementById('roomPrice').value = totalPrice.toFixed(2);
            } else {
                document.getElementById('roomPrice').value = 0;
            }
        }
    }

    // Recalculează prețul când utilizatorul schimbă datele
    document.getElementById('dataCazare').addEventListener('change', calculateTotalPrice);
    document.getElementById('dataDecazare').addEventListener('change', calculateTotalPrice);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
