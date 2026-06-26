
<?php
session_start();
/** @var mysqli $conn */
// Verificăm dacă utilizatorul este logat
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Conectarea la baza de date
include 'db.php';

// Salvăm în sesiune datele primite din pasul 1
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['data_cazare'], $_POST['data_decazare'])) {
    $_SESSION['data_cazare'] = $_POST['data_cazare'];
    $_SESSION['data_decazare'] = $_POST['data_decazare'];
}

// Verificăm dacă există perioada aleasă
if (!isset($_SESSION['data_cazare'], $_SESSION['data_decazare'])) {
    header("Location: pasul_1.php");
    exit();
}

// Preluăm camerele din baza de date
$camere = [];
$result = $conn->query("SELECT * FROM camere");

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $camere[] = $row;
}

// Returnează mai multe imagini pentru fiecare tip de cameră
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

// Când staff-ul selectează camera, salvăm camera și prețul total în sesiune
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cameraID'])) {
    $_SESSION['cameraID'] = $_POST['cameraID'];
    $_SESSION['pret_total'] = $_POST['pret_total'];

    header("Location: pasul_3.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alege Tipul Camerei - Pasul 2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            min-height: 100vh;
            padding-top: 110px;
            color: #3d3128;
        }

        .staff-room-page {
            padding: 40px 20px;
        }

        .staff-room-card {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 18px 45px rgba(47, 36, 29, 0.14);
            border: 1px solid rgba(214, 181, 109, 0.22);
        }

        .back-btn {
            background: #f5eee6;
            color: #3d3128;
            border: 1px solid #e2cfad;
            border-radius: 999px;
            padding: 10px 18px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            margin-bottom: 25px;
        }

        .back-btn:hover {
            background: #ead8b7;
            color: #3d3128;
            transform: translateY(-2px);
        }

        .luxury-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: #3d3128;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #6f6258;
            margin-bottom: 35px;
        }

        .room-option {
            background: #fffaf5;
            border: 1px solid rgba(214, 181, 109, 0.18);
            border-radius: 24px;
            padding: 14px;
            cursor: pointer;
            transition: 0.3s;
            height: 100%;
            box-shadow: 0 10px 25px rgba(47, 36, 29, 0.08);
        }

        .room-option:hover,
        .room-option.selected {
            border: 2px solid #d6b56d;
            transform: translateY(-6px);
            background: #fff7ea;
        }

        .room-main-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 18px;
        }

        .room-option .carousel {
            margin-bottom: 15px;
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

        .room-info p {
            margin-bottom: 8px;
            color: #5f5148;
        }

        .room-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: #3d3128;
            font-weight: 700;
        }

        .price-card {
            display: none;
            margin-top: 35px;
            background: #fcfaf7;
            border-radius: 24px;
            padding: 25px;
            border: 1px solid rgba(214, 181, 109, 0.18);
            text-align: center;
        }

        .price-card .label {
            color: #6f6258;
            margin-bottom: 6px;
        }

        .price-card .price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem;
            color: #3d3128;
            font-weight: 700;
            margin-bottom: 0;
        }

        .btn-next {
            background: linear-gradient(135deg, #e7d2ae, #d6b56d);
            border: none;
            color: #3d3128;
            font-weight: 700;
            border-radius: 999px;
            padding: 15px;
            width: 100%;
            margin-top: 30px;
            transition: 0.3s;
        }

        .btn-next:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(214, 181, 109, 0.25);
            color: #3d3128;
        }

        .steps-info {
            margin-top: 30px;
            background: #fcfaf7;
            border-radius: 22px;
            padding: 20px;
            border: 1px solid rgba(214, 181, 109, 0.18);
            text-align: center;
            color: #6f6258;
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="staff-room-page">
    <div class="staff-room-card">

        <a href="pasul_1.php" class="back-btn">
            ← Înapoi la pasul 1
        </a>

        <h2 class="luxury-title">Alege Tipul Camerei</h2>
        <p class="subtitle">
            Selectează camera dorită pentru perioada aleasă.
        </p>

        <form method="POST">

            <div class="row g-4 justify-content-center">
                <?php foreach ($camere as $camera) {
                    $imaginiCamera = getImagesForRoomType($camera['tip']);
                    ?>
                    <div class="col-md-3">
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

                            <div class="room-info">
                                <p class="room-name">
                                    <?php echo htmlspecialchars($camera['tip']); ?>
                                </p>

                                <p>
                                    <?php echo $camera['pret_noapte']; ?> RON/noapte
                                </p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <!-- Prețul total pentru sejur -->
            <div class="price-card" id="priceCard">
                <p class="label">Preț total pentru sejur</p>
                <p class="price" id="totalPrice">0 RON</p>
            </div>

            <input type="hidden" name="cameraID" id="roomID">
            <input type="hidden" name="pret_total" id="roomPrice">

            <button type="submit" class="btn-next">
                Treci la pasul următor →
            </button>

        </form>

        <div class="steps-info">
            Pasul 2 din 3: alegerea tipului de cameră
        </div>

    </div>
</div>

<script>
    // Datele alese în pasul 1, salvate în sesiune
    const dataCazare = "<?php echo $_SESSION['data_cazare']; ?>";
    const dataDecazare = "<?php echo $_SESSION['data_decazare']; ?>";

    let selectedPrice = 0;

    // Selectează camera și calculează prețul total
    function selectRoom(cameraID, price, event) {
        document.getElementById('roomID').value = cameraID;
        selectedPrice = price;
        calculateTotalPrice();

        document.querySelectorAll('.room-option').forEach(opt => {
            opt.classList.remove('selected');
        });

        event.currentTarget.classList.add('selected');
    }

    // Calculează numărul de nopți și prețul total
    function calculateTotalPrice() {
        if (dataCazare && dataDecazare) {
            const start = new Date(dataCazare.split("-").reverse().join("-"));
            const end = new Date(dataDecazare.split("-").reverse().join("-"));

            const diffTime = end - start;
            const numarNopti = diffTime / (1000 * 3600 * 24);

            if (numarNopti > 0 && selectedPrice > 0) {
                const totalPrice = numarNopti * selectedPrice;

                document.getElementById('totalPrice').innerText = totalPrice.toFixed(2) + " RON";
                document.getElementById('roomPrice').value = totalPrice.toFixed(2);
                document.getElementById('priceCard').style.display = 'block';
            } else {
                document.getElementById('totalPrice').innerText = "0.00 RON";
                document.getElementById('roomPrice').value = "0.00";
            }
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
