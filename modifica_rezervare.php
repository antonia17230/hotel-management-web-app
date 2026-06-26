
<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
// Verificăm dacă utilizatorul este logat
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Verificăm dacă există ID-ul rezervării în URL
if (!isset($_GET['id'])) {
    header("Location: rezervarile_mele.php");
    exit;
}

$id = $_GET['id'];

// Preluăm rezervarea împreună cu tipul camerei
$stmt = $conn->prepare("
    SELECT 
        r.rezervariID,
        r.data_cazare,
        r.data_decazare,
        r.pret_total,
        cam.tip AS tip_camera
    FROM rezervari r
    JOIN camere cam ON r.cameraID = cam.cameraID
    WHERE r.rezervariID = ?
");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo "Rezervarea nu a fost găsită.";
    exit;
}

// Dacă formularul este trimis, actualizăm perioada rezervării
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data_cazare = $_POST['data_cazare'];
    $data_decazare = $_POST['data_decazare'];

    $stmt = $conn->prepare("
        UPDATE rezervari
        SET data_cazare = ?, data_decazare = ?
        WHERE rezervariID = ?
    ");
    $stmt->execute([$data_cazare, $data_decazare, $id]);

    header("Location: rezervarile_mele.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Modifică rezervare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            padding-top: 110px;
            min-height: 100vh;
            color: #3d3128;
        }

        .edit-page {
            padding: 40px 20px;
        }

        .edit-card {
            max-width: 850px;
            margin: 0 auto;
            background: rgba(255,255,255,0.96);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 18px 45px rgba(47,36,29,0.14);
            border: 1px solid rgba(214,181,109,0.22);
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: #3d3128;
            text-align: center;
            margin-bottom: 10px;
        }

        .page-subtitle {
            text-align: center;
            color: #6f6258;
            margin-bottom: 35px;
        }

        .summary-box {
            background: #fffaf5;
            border: 1px solid rgba(214,181,109,0.22);
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .summary-label {
            color: #6f6258;
            margin-bottom: 6px;
            font-size: 0.95rem;
        }

        .summary-value {
            color: #3d3128;
            font-weight: 700;
            margin-bottom: 0;
        }

        .form-label {
            color: #3d3128;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-control {
            border-radius: 16px;
            padding: 15px;
            border: 1px solid #e4d8c7;
            background: #fffdfa;
        }

        .form-control:focus {
            border-color: #d6b56d;
            box-shadow: 0 0 0 0.2rem rgba(214,181,109,0.20);
        }

        .button-row {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-save {
            background: linear-gradient(135deg, #e7d2ae, #d6b56d);
            color: #3d3128;
            border: none;
            border-radius: 999px;
            padding: 14px 28px;
            font-weight: 700;
            text-decoration: none;
            flex: 1;
            transition: 0.3s;
        }

        .btn-back {
            background: #f5eee6;
            color: #3d3128;
            border: 1px solid #e2cfad;
            border-radius: 999px;
            padding: 14px 28px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            flex: 1;
            transition: 0.3s;
        }

        .btn-save:hover,
        .btn-back:hover {
            transform: translateY(-3px);
            color: #3d3128;
            box-shadow: 0 10px 25px rgba(214,181,109,0.25);
        }

        .info-note {
            margin-top: 30px;
            background: #fcfaf7;
            border-radius: 22px;
            padding: 18px;
            border: 1px solid rgba(214,181,109,0.18);
            text-align: center;
            color: #6f6258;
        }

        @media (max-width: 768px) {
            .edit-card {
                padding: 30px 20px;
            }

            .page-title {
                font-size: 2.2rem;
            }

            .button-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="edit-page">
    <div class="edit-card">

        <h2 class="page-title">Modifică rezervarea</h2>
        <p class="page-subtitle">
            Actualizează perioada sejurului pentru rezervarea selectată.
        </p>

        <div class="summary-box">
            <div class="row g-3">
                <div class="col-md-4">
                    <p class="summary-label">Rezervare</p>
                    <p class="summary-value">#<?= htmlspecialchars($row['rezervariID']) ?></p>
                </div>

                <div class="col-md-4">
                    <p class="summary-label">Camera</p>
                    <p class="summary-value"><?= htmlspecialchars($row['tip_camera']) ?></p>
                </div>

                <div class="col-md-4">
                    <p class="summary-label">Preț actual</p>
                    <p class="summary-value"><?= number_format($row['pret_total'], 2) ?> RON</p>
                </div>
            </div>
        </div>

        <form method="POST">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Data cazare</label>
                    <input type="date"
                           name="data_cazare"
                           class="form-control"
                           value="<?= htmlspecialchars($row['data_cazare']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Data plecare</label>
                    <input type="date"
                           name="data_decazare"
                           class="form-control"
                           value="<?= htmlspecialchars($row['data_decazare']) ?>"
                           required>
                </div>
            </div>

            <div class="button-row">
                <button type="submit" class="btn-save">
                    Salvează modificările
                </button>

                <a href="rezervarile_mele.php" class="btn-back">
                    Înapoi la rezervările mele
                </a>
            </div>
        </form>

        <div class="info-note">
            Modificarea actualizează perioada rezervării. Factura va reflecta datele salvate.
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

