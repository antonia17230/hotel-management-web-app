
<?php
session_start();
/** @var mysqli $conn */

// Verificăm dacă utilizatorul este logat și are rol de staff
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

// Conectarea la baza de date
include 'db.php';

// Verificăm dacă au fost parcurși pașii anteriori
if (!isset($_SESSION['cameraID'], $_SESSION['data_cazare'], $_SESSION['data_decazare'], $_SESSION['pret_total'])) {
    header("Location: pasul_1.php");
    exit();
}

$cameraID = $_SESSION['cameraID'];
$data_cazare = $_SESSION['data_cazare'];
$data_decazare = $_SESSION['data_decazare'];
$pret_total = $_SESSION['pret_total'];

// Preluăm camera selectată
$stmt_camera = $conn->prepare("SELECT * FROM camere WHERE cameraID = ?");
$stmt_camera->execute([$cameraID]);
$camera = $stmt_camera->fetch(PDO::FETCH_ASSOC);

if (!$camera) {
    echo "Camera nu a fost găsită.";
    exit();
}

// Convertim data din format d-m-Y în Y-m-d pentru baza de date
function convertDateForDatabase($date) {
    $dateObject = DateTime::createFromFormat('d-m-Y', $date);
    return $dateObject ? $dateObject->format('Y-m-d') : $date;
}

// La trimiterea formularului, salvăm clientul și rezervarea
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $data_nasterii = $_POST['data_nasterii'];
    $cetatenia = $_POST['cetatenia'];
    $cnp = $_POST['cnp'];
    $adresa = $_POST['adresa'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $metoda_plata = $_POST['metoda_plata'];

    $data_cazare_db = convertDateForDatabase($data_cazare);
    $data_decazare_db = convertDateForDatabase($data_decazare);

    // Salvăm clientul principal
    $stmt_client = $conn->prepare("
        INSERT INTO clienti 
        (nume, prenume, data_nasterii, cetatenia, cnp, adresa, telefon, email) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt_client->execute([
        $nume,
        $prenume,
        $data_nasterii,
        $cetatenia,
        $cnp,
        $adresa,
        $telefon,
        $email
    ]);

    $clientID = $conn->lastInsertId();

    // Salvăm alți oaspeți, dacă există
    if (isset($_POST['alti_oaspeti']) && $_POST['alti_oaspeti'] == 'da' && intval($_POST['numar_oaspeti']) > 0) {
        for ($i = 1; $i <= intval($_POST['numar_oaspeti']); $i++) {
            $stmt_oaspete = $conn->prepare("
                INSERT INTO oaspeti 
                (clientID, nume, prenume, data_nasterii, cetatenia, cnp, adresa, telefon, email) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt_oaspete->execute([
                $clientID,
                $_POST['nume_oaspete_' . $i],
                $_POST['prenume_oaspete_' . $i],
                $_POST['data_nasterii_oaspete_' . $i],
                $_POST['cetatenia_oaspete_' . $i],
                $_POST['cnp_oaspete_' . $i],
                $_POST['adresa_oaspete_' . $i],
                $_POST['telefon_oaspete_' . $i],
                $_POST['email_oaspete_' . $i]
            ]);
        }
    }

    // Salvăm rezervarea
    $stmt_rezervare = $conn->prepare("
        INSERT INTO rezervari 
        (cameraID, clientID, data_cazare, data_decazare, pret_total, metoda_plata) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt_rezervare->execute([
        $cameraID,
        $clientID,
        $data_cazare_db,
        $data_decazare_db,
        $pret_total,
        $metoda_plata
    ]);

    $rezervareID = $conn->lastInsertId();

    header("Location: confirmare_rezervare.php?rezervareID=" . $rezervareID);
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Completează Datele Clientului</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            min-height: 100vh;
            padding-top: 110px;
            color: #3d3128;
        }

        .staff-client-page {
            padding: 40px 20px;
        }

        .staff-client-card {
            max-width: 1100px;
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

        .reservation-summary {
            background: #fffaf5;
            border-radius: 24px;
            padding: 25px;
            border: 1px solid rgba(214, 181, 109, 0.22);
            margin-bottom: 35px;
        }

        .summary-item {
            color: #6f6258;
            margin-bottom: 8px;
        }

        .summary-item strong {
            color: #3d3128;
        }

        .form-section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #3d3128;
            margin: 30px 0 18px;
            border-bottom: 1px solid #ead8b7;
            padding-bottom: 8px;
        }

        .form-label {
            color: #3d3128;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            padding: 14px;
            border: 1px solid #e4d8c7;
            background: #fffdfa;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #d6b56d;
            box-shadow: 0 0 0 0.2rem rgba(214, 181, 109, 0.20);
        }

        .guest-box {
            background: #fcfaf7;
            border-radius: 22px;
            border: 1px solid rgba(214, 181, 109, 0.18);
            padding: 25px;
            margin-top: 20px;
        }

        .btn-confirm {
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

        .btn-confirm:hover {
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

<div class="staff-client-page">
    <div class="staff-client-card">

        <a href="pasul_2.php" class="back-btn">
            ← Înapoi la pasul 2
        </a>

        <h2 class="luxury-title">Completează Datele Clientului</h2>
        <p class="subtitle">
            Introdu datele clientului pentru finalizarea rezervării.
        </p>

        <!-- Rezumatul rezervării selectate în pașii anteriori -->
        <div class="reservation-summary">
            <div class="row">
                <div class="col-md-3">
                    <p class="summary-item">Camera:</p>
                    <strong><?= htmlspecialchars($camera['tip']) ?></strong>
                </div>

                <div class="col-md-3">
                    <p class="summary-item">Perioada:</p>
                    <strong><?= htmlspecialchars($data_cazare) ?> - <?= htmlspecialchars($data_decazare) ?></strong>
                </div>

                <div class="col-md-3">
                    <p class="summary-item">Preț/noapte:</p>
                    <strong><?= number_format($camera['pret_noapte'], 2) ?> RON</strong>
                </div>

                <div class="col-md-3">
                    <p class="summary-item">Preț total:</p>
                    <strong><?= number_format($pret_total, 2) ?> RON</strong>
                </div>
            </div>
        </div>

        <form method="POST">

            <div class="form-section-title">Metoda de plată</div>

            <div class="mb-4">
                <label class="form-label">Alege metoda de plată</label>
                <select name="metoda_plata" class="form-select" required>
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                </select>
            </div>

            <div class="form-section-title">Date client principal</div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nume</label>
                    <input type="text" name="nume" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prenume</label>
                    <input type="text" name="prenume" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Data nașterii</label>
                    <input type="date" name="data_nasterii" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cetățenie</label>
                    <input type="text" name="cetatenia" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">CNP</label>
                    <input type="text" name="cnp" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Adresă</label>
                    <input type="text" name="adresa" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="telefon" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="form-section-title">Alți oaspeți / copii</div>

            <div class="mb-3">
                <label class="form-label">Există și alți oaspeți?</label>
                <select name="alti_oaspeti" id="altiOaspeti" class="form-select" required>
                    <option value="nu">Nu sunt alți oaspeți</option>
                    <option value="da">Da, sunt și alți oaspeți</option>
                </select>
            </div>

            <div id="numarOaspetiContainer" class="mb-3 d-none">
                <label class="form-label">Număr oaspeți/copii</label>
                <input type="number"
                       name="numar_oaspeti"
                       id="numarOaspeti"
                       class="form-control"
                       placeholder="Exemplu: 2"
                       min="1">
            </div>

            <div id="oaspetiContainer"></div>

            <button type="submit" class="btn-confirm">
                Confirmă rezervarea
            </button>

        </form>

        <div class="steps-info">
            Pasul 3 din 3: completarea datelor clientului
        </div>

    </div>
</div>

<script>
    const altiOaspetiSelect = document.getElementById('altiOaspeti');
    const numarOaspetiContainer = document.getElementById('numarOaspetiContainer');
    const numarOaspetiInput = document.getElementById('numarOaspeti');
    const oaspetiContainer = document.getElementById('oaspetiContainer');

    // Afișează câmpul pentru numărul de oaspeți doar dacă este selectată opțiunea "Da"
    altiOaspetiSelect.addEventListener('change', function () {
        if (this.value === 'da') {
            numarOaspetiContainer.classList.remove('d-none');
        } else {
            numarOaspetiContainer.classList.add('d-none');
            numarOaspetiInput.value = '';
            oaspetiContainer.innerHTML = '';
        }
    });

    // Generează automat formulare pentru fiecare oaspete suplimentar
    numarOaspetiInput.addEventListener('input', function () {
        const numar = parseInt(this.value);
        oaspetiContainer.innerHTML = '';

        if (isNaN(numar) || numar <= 0) return;

        for (let i = 1; i <= numar; i++) {
            oaspetiContainer.innerHTML += `
                <div class="guest-box">
                    <h5>Oaspete ${i}</h5>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <input type="text" name="nume_oaspete_${i}" class="form-control" placeholder="Nume" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="prenume_oaspete_${i}" class="form-control" placeholder="Prenume" required>
                        </div>

                        <div class="col-md-6">
                            <input type="date" name="data_nasterii_oaspete_${i}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="cetatenia_oaspete_${i}" class="form-control" placeholder="Cetățenie" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="cnp_oaspete_${i}" class="form-control" placeholder="CNP" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="adresa_oaspete_${i}" class="form-control" placeholder="Adresă" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="telefon_oaspete_${i}" class="form-control" placeholder="Telefon" required>
                        </div>

                        <div class="col-md-6">
                            <input type="email" name="email_oaspete_${i}" class="form-control" placeholder="Email" required>
                        </div>
                    </div>
                </div>
            `;
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
