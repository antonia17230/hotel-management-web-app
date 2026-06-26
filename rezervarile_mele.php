
<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
// Verificăm dacă utilizatorul este logat
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION['user_id'];

// Preluăm rezervările utilizatorului logat.
// Am adăugat și tabela camere, ca să afișăm tipul camerei, nu doar ID-ul.
$sql = "
SELECT 
    r.rezervariID,
    r.cameraID,
    r.data_cazare,
    r.data_decazare,
    r.pret_total,
    cam.tip AS tip_camera
FROM rezervari r
JOIN clienti c ON r.clientID = c.clientID
JOIN camere cam ON r.cameraID = cam.cameraID
WHERE c.user_id = ?
ORDER BY r.data_cazare DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([$userID]);
$rezervari = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Rezervările mele</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            padding-top: 110px;
            color: #3d3128;
        }

        .reservations-page {
            padding: 40px 20px;
        }

        .reservations-card {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255,255,255,0.96);
            border-radius: 32px;
            padding: 40px;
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

        .table {
            border-radius: 22px;
            overflow: hidden;
            background: white;
        }

        .table thead th {
            background: #e9decd !important;
            color: #3d3128 !important;
            border: none;
            padding: 16px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: #4b4038;
        }

        .status-badge {
            border-radius: 999px;
            padding: 7px 13px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .status-future {
            background: #f4c247;
            color: #3d3128;
        }

        .status-active {
            background: #3f8f5b;
            color: white;
        }

        .status-finished {
            background: #9ca3af;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-factura,
        .btn-modifica,
        .btn-anuleaza {
            border-radius: 999px;
            border: none;
            padding: 8px 15px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .btn-factura {
            background: #6ec1e4;
            color: white;
        }

        .btn-modifica {
            background: #f4c247;
            color: #3d3128;
        }

        .btn-anuleaza {
            background: #dc4c64;
            color: white;
        }

        .btn-factura:hover,
        .btn-modifica:hover,
        .btn-anuleaza:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .empty-box {
            text-align: center;
            padding: 50px;
            background: #fffaf5;
            border-radius: 24px;
            border: 1px solid rgba(214,181,109,0.18);
            color: #6f6258;
        }

        @media (max-width: 768px) {
            .reservations-card {
                padding: 30px 20px;
            }

            .page-title {
                font-size: 2.2rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="reservations-page">
    <div class="reservations-card">

        <h2 class="page-title">Rezervările mele</h2>
        <p class="page-subtitle">
            Aici poți vedea rezervările tale, factura și opțiunile disponibile.
        </p>

        <?php if (count($rezervari) == 0) { ?>

            <div class="empty-box">
                Nu ai nicio rezervare înregistrată momentan.
            </div>

        <?php } else { ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Camera</th>
                        <th>Data cazare</th>
                        <th>Data plecare</th>
                        <th>Preț</th>
                        <th>Status</th>
                        <th>Acțiuni</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($rezervari as $row) {
                        $azi = date('Y-m-d');

                        if ($row['data_cazare'] > $azi) {
                            $status = '<span class="status-badge status-future">Viitoare</span>';
                        } elseif ($row['data_cazare'] <= $azi && $row['data_decazare'] >= $azi) {
                            $status = '<span class="status-badge status-active">Activă</span>';
                        } else {
                            $status = '<span class="status-badge status-finished">Finalizată</span>';
                        }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['rezervariID']) ?></td>

                            <td>
                                <?= htmlspecialchars($row['tip_camera']) ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($row['data_cazare'])) ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($row['data_decazare'])) ?>
                            </td>

                            <td>
                                <strong><?= number_format($row['pret_total'], 2) ?> RON</strong>
                            </td>

                            <td>
                                <?= $status ?>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="factura.php?rezervareID=<?= $row['rezervariID'] ?>" class="btn-factura">
                                        Factură
                                    </a>

                                    <a href="modifica_rezervare.php?id=<?= $row['rezervariID'] ?>" class="btn-modifica">
                                        Modifică
                                    </a>

                                    <a href="sterge_rezervare.php?id=<?= $row['rezervariID'] ?>"
                                       class="btn-anuleaza"
                                       onclick="return confirm('Sigur vrei să anulezi rezervarea?')">
                                        Anulează
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

        <?php } ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
