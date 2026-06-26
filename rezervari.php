<?php
session_start();
include 'db.php';
/** @var mysqli $conn */

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

$cautare = isset($_GET['cautare']) ? $_GET['cautare'] : '';
$metoda_plata = isset($_GET['metoda_plata']) ? $_GET['metoda_plata'] : '';
$data_cazare = isset($_GET['data_cazare']) ? $_GET['data_cazare'] : '';

$sql = "
    SELECT 
        r.rezervariID,
        c.nume,
        c.prenume,
        cam.tip,
        r.data_cazare,
        r.data_decazare,
        r.pret_total,
        r.metoda_plata
    FROM rezervari r
    JOIN clienti c ON r.clientID = c.clientID
    JOIN camere cam ON r.cameraID = cam.cameraID
    WHERE 1=1
";

$params = [];

if (!empty($cautare)) {
    $sql .= " AND (c.nume LIKE ? OR c.prenume LIKE ?)";
    $params[] = "%$cautare%";
    $params[] = "%$cautare%";
}

if (!empty($metoda_plata)) {
    $sql .= " AND r.metoda_plata = ?";
    $params[] = $metoda_plata;
}

if (!empty($data_cazare)) {
    $sql .= " AND r.data_cazare = ?";
    $params[] = $data_cazare;
}

$sql .= " ORDER BY r.data_cazare DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Rezervări - Staff</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>

        body{
            background: linear-gradient(135deg,#f8f5f0,#efe7dc);
            padding-top:110px;
        }

        .reservations-page{
            padding:40px 20px;
        }

        .reservations-card{
            max-width:1400px;
            margin:auto;
            background:white;
            border-radius:32px;
            padding:40px;
            box-shadow:0 18px 45px rgba(47,36,29,0.14);
            border:1px solid rgba(214,181,109,0.22);
        }

        .reservations-title{
            font-family:'Cormorant Garamond', serif;
            font-size:3rem;
            color:#3d3128;
            text-align:center;
            margin-bottom:35px;
        }

        .filter-box{
            background:#fcfaf7;
            border-radius:24px;
            padding:25px;
            margin-bottom:30px;
            border:1px solid rgba(214,181,109,0.18);
        }

        .form-label{
            font-weight:600;
            color:#5f5148;
        }

        .form-control,
        .form-select{
            border-radius:16px;
            border:1px solid #e6d7c3;
            padding:13px;
            background:#fff;
        }

        .form-control:focus,
        .form-select:focus{
            border-color:#d6b56d;
            box-shadow:0 0 0 0.2rem rgba(214,181,109,0.2);
        }

        .table{
            border-radius:22px;
            overflow:hidden;
            background:white;
        }

        .table thead th{
            background:#e9decd !important;
            color:#3d3128 !important;
            border:none;
            padding:18px;
            font-size:15px;
        }

        .table td{
            padding:16px;
            vertical-align:middle;
            color:#5f5148;
        }

        .table tbody tr:hover{
            background:#fcf8f2;
            transition:0.2s;
        }

        .badge{
            border-radius:999px;
            padding:8px 14px;
            font-size:12px;
            font-weight:700;
        }

        .btn-luxury{
            background:linear-gradient(135deg,#e7d2ae,#d6b56d);
            border:none;
            color:#3d3128;
            font-weight:700;
            border-radius:999px;
            padding:12px 20px;
            transition:0.2s;
            text-decoration:none;
            display:inline-block;
        }

        .btn-luxury:hover{
            transform:translateY(-2px);
            color:#3d3128;
        }

        .btn-outline-luxury{
            border:1px solid #d6b56d;
            color:#3d3128;
            border-radius:999px;
            padding:10px 16px;
            font-weight:600;
            background:white;
            text-decoration:none;
            display:inline-block;
        }

        .btn-outline-luxury:hover{
            background:#f8f1e4;
            color:#3d3128;
        }

        .action-buttons{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        @media(max-width:768px){

            .reservations-card{
                padding:25px;
            }

            .reservations-title{
                font-size:2.2rem;
            }

        }

    </style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="reservations-page">

    <div class="reservations-card">

        <h1 class="reservations-title">
            Rezervări Hotel
        </h1>

        <form method="GET" class="filter-box">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Caută client</label>

                    <input type="text"
                           name="cautare"
                           class="form-control"
                           placeholder="Nume sau prenume"
                           value="<?= htmlspecialchars($cautare) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Metoda de plată</label>

                    <select name="metoda_plata" class="form-select">

                        <option value="">Toate</option>

                        <option value="cash"
                            <?= $metoda_plata == 'cash' ? 'selected' : '' ?>>
                            Cash
                        </option>

                        <option value="card"
                            <?= $metoda_plata == 'card' ? 'selected' : '' ?>>
                            Card
                        </option>

                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Data cazare</label>

                    <input type="date"
                           name="data_cazare"
                           class="form-control"
                           value="<?= htmlspecialchars($data_cazare) ?>">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn-luxury w-100">
                        Filtrează
                    </button>
                </div>

                <div class="col-md-12 text-end">
                    <a href="rezervari.php" class="btn-outline-luxury">
                        Resetează filtrele
                    </a>
                </div>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                <tr>
                    <th>Nume</th>
                    <th>Prenume</th>
                    <th>Tip cameră</th>
                    <th>Data cazare</th>
                    <th>Data decazare</th>
                    <th>Preț total</th>
                    <th>Plată</th>
                    <th>Status</th>
                    <th>Acțiuni</th>
                </tr>

                </thead>

                <tbody>

                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                    $today = date('Y-m-d');

                    if ($row['data_cazare'] <= $today && $row['data_decazare'] >= $today) {

                        $status = '<span class="badge bg-primary">Cazat</span>';

                    } elseif ($row['data_cazare'] > $today) {

                        $status = '<span class="badge bg-warning text-dark">Rezervare viitoare</span>';

                    } else {

                        $status = '<span class="badge bg-secondary">Finalizată</span>';
                    }

                    ?>

                    <tr>

                        <td><?= htmlspecialchars($row['nume']) ?></td>

                        <td><?= htmlspecialchars($row['prenume']) ?></td>

                        <td><?= htmlspecialchars($row['tip']) ?></td>

                        <td><?= date('d-m-Y', strtotime($row['data_cazare'])) ?></td>

                        <td><?= date('d-m-Y', strtotime($row['data_decazare'])) ?></td>

                        <td>
                            <?= number_format($row['pret_total'], 2, ',', ' ') ?> RON
                        </td>

                        <td>
                            <?= ucfirst(htmlspecialchars($row['metoda_plata'])) ?>
                        </td>

                        <td><?= $status ?></td>

                        <td>

                            <div class="action-buttons">

                                <a href="staff_gestionare_rezervare.php?rezervareID=<?= $row['rezervariID'] ?>"
                                   class="btn-outline-luxury">

                                    Gestionează
                                </a>

                                <a href="factura.php?rezervareID=<?= $row['rezervariID'] ?>"
                                   class="btn-outline-luxury">

                                    🧾 Factură
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="staff_dashboard.php"
           class="btn-luxury w-100 text-center mt-4">

            Înapoi la Dashboard
        </a>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>