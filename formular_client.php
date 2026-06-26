<?php
session_start();
/** @var mysqli $conn */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $data_nasterii = $_POST['data_nasterii'];
    $cetatenia = $_POST['cetatenia'];
    $cnp = $_POST['cnp'];
    $adresa = $_POST['adresa'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $user_id = $_SESSION['user_id'];

    $stmt_client = $conn->prepare("
        INSERT INTO clienti 
        (nume, prenume, data_nasterii, cetatenia, cnp, adresa, telefon, email, user_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt_client->execute([
        $nume,
        $prenume,
        $data_nasterii,
        $cetatenia,
        $cnp,
        $adresa,
        $telefon,
        $email,
        $user_id
    ]);

    $clientID = $conn->lastInsertId();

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

    $cameraID = $_SESSION['cameraID'];
    $data_cazare = $_SESSION['data_cazare'];
    $data_decazare = $_SESSION['data_decazare'];
    $pret_total = $_SESSION['pret_total'];
    $metoda_plata = $_SESSION['metoda_plata'];

    $stmt_rezervare = $conn->prepare("
        INSERT INTO rezervari 
        (cameraID, clientID, data_cazare, data_decazare, pret_total, metoda_plata) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt_rezervare->execute([
        $cameraID,
        $clientID,
        $data_cazare,
        $data_decazare,
        $pret_total,
        $metoda_plata
    ]);

    $rezervareID = $conn->lastInsertId();

    header("Location: confirmare_rezervare.php?rezervareID=" . $rezervareID);
    exit();
    //$stmt_update = $conn->prepare("UPDATE camere SET numar_disponibil = numar_disponibil - 1 WHERE cameraID = ?");
    //$stmt_update->execute([$cameraID]);

   // header("Location: confirmare_rezervare.php");
   // exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completează Datele Clientului</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<<style>
    body{
        background: linear-gradient(135deg,#f8f5f0,#efe7dc);
    }

    .client-page{
        min-height: calc(100vh - 120px);
        display:flex;
        justify-content:center;
        align-items:center;
        padding:40px 20px;
    }

    .client-card{
        width:100%;
        max-width:1100px;
        background:rgba(255,255,255,0.96);
        padding:45px;
        border-radius:32px;
        box-shadow:0 18px 45px rgba(47,36,29,0.14);
        border:1px solid rgba(214,181,109,0.20);
    }

    .form-section-title{
        font-size:1.3rem;
        font-weight:700;
        margin-bottom:20px;
        color:#3d3128;
    }

    .form-control,
    .form-select{
        border-radius:16px;
        padding:14px;
        border:1px solid #e4d8c7;
        background:#fffdfa;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:#d6b56d;
        box-shadow:0 0 0 0.15rem rgba(214,181,109,0.18);
    }

    .btn-success{
        background:linear-gradient(135deg,#e7d2ae,#d6b56d) !important;
        border:none !important;
        color:#3d3128 !important;
        font-weight:700;
        border-radius:999px !important;
        padding:14px !important;
    }

    .btn-success:hover{
        transform:translateY(-3px);
        box-shadow:0 10px 25px rgba(214,181,109,0.25);
    }

    .guest-box{
        background:#fcfaf7;
        border-radius:20px;
        padding:25px;
        border:1px solid rgba(214,181,109,0.15);
    }
</style>
<body>


<div class="client-page">
    <div class="client-card">
        <?php include 'navbar.php'; ?>
        <h2 class="text-center luxury-title mb-4">🔒 Completează Datele Clientului</h2>

        <form method="POST">
            <div class="form-section-title">
                <i class="bi bi-person-fill"></i> Date Client Principal
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label>Nume</label>
                    <input type="text" name="nume" class="form-control" placeholder="Nume" required>
                </div>

                <div class="col-md-6">
                    <label>Prenume</label>
                    <input type="text" name="prenume" class="form-control" placeholder="Prenume" required>
                </div>

                <div class="col-md-6">
                    <label>Data Nașterii</label>
                    <input type="date" name="data_nasterii" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Cetățenie</label>
                    <input type="text" name="cetatenia" class="form-control" placeholder="Cetățenie" required>
                </div>

                <div class="col-md-6">
                    <label>CNP</label>
                    <input type="text" name="cnp" class="form-control" placeholder="CNP" required>
                </div>

                <div class="col-md-6">
                    <label>Adresă</label>
                    <input type="text" name="adresa" class="form-control" placeholder="Adresă" required>
                </div>

                <div class="col-md-6">
                    <label>Telefon</label>
                    <input type="text" name="telefon" class="form-control" placeholder="Telefon" required>
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
            </div>

            <div class="form-section-title">
                <i class="bi bi-people-fill"></i> Alți Oaspeți / Copii
            </div>

            <div class="mb-3">
                <select name="alti_oaspeti" id="altiOaspeti" class="form-select" required>
                    <option value="nu">Nu sunt alți oaspeți</option>
                    <option value="da">Da, sunt și alți oaspeți</option>
                </select>
            </div>

            <div id="numarOaspetiContainer" class="mb-3 d-none">
                <input type="number" name="numar_oaspeti" id="numarOaspeti" class="form-control" placeholder="Număr oaspeți/copii" min="1">
            </div>

            <div id="oaspetiContainer"></div>

            <button type="submit" class="btn btn-success w-100 mt-4">
                ✅ Confirmă Rezervarea
            </button>
        </form>
    </div>
</div>

<script>
    const altiOaspetiSelect = document.getElementById('altiOaspeti');
    const numarOaspetiContainer = document.getElementById('numarOaspetiContainer');
    const numarOaspetiInput = document.getElementById('numarOaspeti');
    const oaspetiContainer = document.getElementById('oaspetiContainer');

    altiOaspetiSelect.addEventListener('change', function () {
        if (this.value === 'da') {
            numarOaspetiContainer.classList.remove('d-none');
            updateOaspetiForm();
        } else {
            numarOaspetiContainer.classList.add('d-none');
            oaspetiContainer.innerHTML = '';
        }
    });

    numarOaspetiInput.addEventListener('input', updateOaspetiForm);

    function updateOaspetiForm() {
        const numar = parseInt(numarOaspetiInput.value);
        oaspetiContainer.innerHTML = '';

        if (isNaN(numar) || numar <= 0) {
            return;
        }

        for (let i = 1; i <= numar; i++) {
            oaspetiContainer.innerHTML += `
                <div class="guest-box mb-4 p-3">
                    <h5>👤 Oaspete ${i}</h5>
                    <input type="text" name="nume_oaspete_${i}" class="form-control mb-2" placeholder="Nume" required>
                    <input type="text" name="prenume_oaspete_${i}" class="form-control mb-2" placeholder="Prenume" required>
                    <input type="date" name="data_nasterii_oaspete_${i}" class="form-control mb-2" required>
                    <input type="text" name="cetatenia_oaspete_${i}" class="form-control mb-2" placeholder="Cetățenie" required>
                    <input type="text" name="cnp_oaspete_${i}" class="form-control mb-2" placeholder="CNP" required>
                    <input type="text" name="adresa_oaspete_${i}" class="form-control mb-2" placeholder="Adresă" required>
                    <input type="text" name="telefon_oaspete_${i}" class="form-control mb-2" placeholder="Telefon" required>
                    <input type="email" name="email_oaspete_${i}" class="form-control mb-2" placeholder="Email" required>
                </div>
            `;
        }
    }
</script>

</body>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>