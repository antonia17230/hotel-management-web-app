<?php
include 'db.php';
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "management_hotelier";

$conn = new mysqli($servername, $username, $password, $database);

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['rezervareID'])) {
    echo "ID-ul rezervării nu este valid!";
    exit();
}

$rezervareID = $_GET['rezervareID'];

// Preluăm informațiile despre rezervare din baza de date
$sql_rezervare = "SELECT * FROM rezervari WHERE rezervariID = ?";
$stmt = $conn->prepare($sql_rezervare);
$stmt->bind_param("i", $rezervareID);
$stmt->execute();
$result = $stmt->get_result();
$rezervare = $result->fetch_assoc();
$stmt->close();

if (!$rezervare) {
    echo "Rezervarea nu a fost găsită!";
    exit();
}

// Preluăm detaliile camerei
$sql_camera = "SELECT * FROM camere WHERE cameraID = ?";
$stmt_camera = $conn->prepare($sql_camera);
$stmt_camera->bind_param("i", $rezervare['cameraID']);
$stmt_camera->execute();
$camera = $stmt_camera->get_result()->fetch_assoc();
$stmt_camera->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        // Verificăm ce câmpuri au fost modificate și actualizăm doar acelea
        switch ($action) {
            case 'update_rezervare':
                // Dacă data cazării a fost schimbată
                if (!empty($_POST['data_cazare_reprogramata'])) {
                    $noua_data_cazare = $_POST['data_cazare_reprogramata'];
                    $update_data_cazare = "UPDATE rezervari SET data_cazare = ? WHERE rezervariID = ?";
                    $stmt_update_data_cazare = $conn->prepare($update_data_cazare);
                    $stmt_update_data_cazare->bind_param("si", $noua_data_cazare, $rezervareID);
                    $stmt_update_data_cazare->execute();
                    $stmt_update_data_cazare->close();
                }

                // Dacă data decazării a fost schimbată
                if (!empty($_POST['data_decazare_reprogramata'])) {
                    $noua_data_decazare = $_POST['data_decazare_reprogramata'];
                    $update_data_decazare = "UPDATE rezervari SET data_decazare = ? WHERE rezervariID = ?";
                    $stmt_update_data_decazare = $conn->prepare($update_data_decazare);
                    $stmt_update_data_decazare->bind_param("si", $noua_data_decazare, $rezervareID);
                    $stmt_update_data_decazare->execute();
                    $stmt_update_data_decazare->close();
                }

                // Dacă s-a schimbat tipul camerei
                if (!empty($_POST['cameraID'])) {
                    $cameraID = $_POST['cameraID'];
                    $update_camera = "UPDATE rezervari SET cameraID = ? WHERE rezervariID = ?";
                    $stmt_update_camera = $conn->prepare($update_camera);
                    $stmt_update_camera->bind_param("ii", $cameraID, $rezervareID);
                    $stmt_update_camera->execute();
                    $stmt_update_camera->close();
                }

                // Dacă s-a schimbat metoda de plată
                if (!empty($_POST['metoda_plata'])) {
                    $metoda_plata = $_POST['metoda_plata'];
                    $update_plata = "UPDATE rezervari SET metoda_plata = ? WHERE rezervariID = ?";
                    $stmt_update_plata = $conn->prepare($update_plata);
                    $stmt_update_plata->bind_param("si", $metoda_plata, $rezervareID);
                    $stmt_update_plata->execute();
                    $stmt_update_plata->close();
                }

                // Recalculăm prețul pe baza camerei și numărului de nopți
                $noua_data_cazare = $_POST['data_cazare_reprogramata'] ?? $rezervare['data_cazare'];
                $noua_data_decazare = $_POST['data_decazare_reprogramata'] ?? $rezervare['data_decazare'];
                $data_inceput = new DateTime($noua_data_cazare);
                $data_sfarsit = new DateTime($noua_data_decazare);
                $diferenta = $data_inceput->diff($data_sfarsit);
                $numar_nopti = $diferenta->days;
                $pret_per_noapte = $camera['pret_noapte'];
                $pret_total = $numar_nopti * $pret_per_noapte;

                // Actualizăm prețul total
                $update_pret = "UPDATE rezervari SET pret_total = ? WHERE rezervariID = ?";
                $stmt_update_pret = $conn->prepare($update_pret);
                $stmt_update_pret->bind_param("di", $pret_total, $rezervareID);
                $stmt_update_pret->execute();
                $stmt_update_pret->close();

                // Mesaj de confirmare
                $_SESSION['message'] = 'Rezervarea a fost actualizată cu succes!';
                header("Location: staff_gestionare_rezervare.php?rezervareID=$rezervareID");
                exit();
                break;

            default:
                $_SESSION['message'] = 'Acțiune necunoscută!';
                header("Location: staff_gestionare_rezervare.php?rezervareID=$rezervareID");
                exit();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionare Rezervare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<body>
<?php include 'navbar.php'; ?>a

<div class="main-box form-box">
    <h2 class="luxury-title text-center mb-4">Gestionare Rezervare - ID: 16</h2>
    <form action="staff_gestionare_rezervare_action.php" method="POST">
        <input type="hidden" name="rezervareID" value="16">

        <div class="mb-3">
            <label for="dataCazare" class="form-label">Noua Data Cazare</label>
            <input type="date" name="data_cazare" class="form-select" required>
        </div>

        <div class="mb-3">
            <label for="dataDecazare" class="form-label">Noua Data Decazare</label>
            <input type="date" name="data_decazare" class="form-select" required>
        </div>

        <div class="mb-3">
            <label for="cameraID" class="form-label">Alege tipul camerei</label>
            <select name="cameraID" class="form-select" required>
                <option value="1">Single</option>
                <option value="2">Dubla</option>
                <option value="3">Dubla - Pat Matrimonial</option>
                <option value="4">Tripla</option>
                <option value="5">Lux</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="metodaPlata" class="form-label">Metoda de Plată</label>
            <select name="metoda_plata" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
            </select>
        </div>

        <button type="submit" class="btn luxury-btn">Actualizează Rezervarea</button>
        <a href="rezervari.php" class="btn luxury-btn-outline mt-3">Înapoi la Rezervări</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

