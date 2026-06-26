<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['rezervareID'])) {
    echo "Factura invalidă.";
    exit;
}

$rezervareID = $_GET['rezervareID'];

$stmt = $conn->prepare("
    SELECT 
        r.rezervariID,
        r.data_cazare,
        r.data_decazare,
        r.pret_total,
        r.metoda_plata,
        c.nume,
        c.prenume,
        c.email,
        c.telefon,
        c.adresa,
        cam.tip
    FROM rezervari r
    JOIN clienti c ON r.clientID = c.clientID
    JOIN camere cam ON r.cameraID = cam.cameraID
    WHERE r.rezervariID = ?
   
");
$dashboardLink = (isset($_SESSION['role']) && $_SESSION['role'] == 'staff') ? 'staff_dashboard.php' : 'client_dashboard.php';

$stmt->execute([$rezervareID]);
$factura = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$factura) {
    echo "Factura nu a fost găsită.";
    exit;
}

$numar_nopti = (strtotime($factura['data_decazare']) - strtotime($factura['data_cazare'])) / (60 * 60 * 24);
if ($numar_nopti <= 0) {
    $numar_nopti = 1;
}

$pret_noapte = $factura['pret_total'] / $numar_nopti;
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Factură Hotel Elegance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            font-family: 'Inter', Arial, sans-serif;
            color: #4b4038;
        }

        .invoice-wrapper {
            max-width: 950px;
            margin: 50px auto;
            background: #fffdf9;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 55px rgba(75, 64, 56, 0.16);
            border: 1px solid #eadcc8;
        }

        .invoice-header {
            background: linear-gradient(135deg, #f6ead8, #e2cda8);
            color: #3f342d;
            padding: 45px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hotel-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .hotel-subtitle {
            color: #6e6258;
            font-size: 15px;
        }

        .invoice-badge {
            background: rgba(255,255,255,0.55);
            border: 1px solid #d8c2a0;
            padding: 22px 28px;
            border-radius: 22px;
            text-align: right;
        }

        .invoice-badge h2 {
            margin: 0;
            font-size: 28px;
            color: #4b4038;
        }

        .info-card {
            background: #fdf8f1;
            border: 1px solid #eadcc8;
            border-radius: 20px;
            padding: 25px;
        }

        .info-card h3 {
            margin-top: 0;
            color: #8a6a32;
            font-size: 22px;
        }

        th {
            background: #4b4038;
            color: #fffaf3;
            padding: 15px;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #fdf8f1;
        }

        .total-content {
            background: #fff7e8;
            border: 2px solid #d6b56d;
            border-radius: 22px;
            padding: 25px 35px;
            min-width: 300px;
            text-align: right;
        }

        .total-content h2 {
            margin: 8px 0 0;
            color: #8a6a32;
            font-size: 34px;
        }

        .footer-note {
            margin-top: 35px;
            background: #f8f1e7;
            border-left: 5px solid #d6b56d;
            padding: 18px;
            border-radius: 14px;
            color: #6e6258;
        }

        .actions {
            padding: 30px 40px;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            background: #fdf8f1;
        }

        .paid-stamp {
            display: inline-block;
            margin-top: 12px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #efe1c7;
            color: #6f5423;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="invoice-wrapper">
    <?php if (isset($_GET['success']) && $_GET['success'] == 1) { ?>
        <div style="background:#dcfce7; color:#166534; padding:18px; text-align:center; font-weight:bold;">
            ✅ Rezervarea a fost realizată cu succes! Factura a fost generată automat.
        </div>
    <?php } ?>
    <div class="invoice-header">
        <div>
            <div class="hotel-name">Hotel Elegance</div>
            <div class="hotel-subtitle">Relaxare și lux în inima orașului</div>
            <div class="hotel-subtitle">Strada Lalelelor nr. 25, Cluj-Napoca</div>
            <div class="hotel-subtitle">Telefon: +40 745 123 456</div>
            <div class="hotel-subtitle">Email: contact@hotelelegance.ro</div>
        </div>

        <div class="invoice-badge">
            <h2>FACTURĂ</h2>
            <p>#<?= htmlspecialchars($factura['rezervariID']) ?></p>
            <small>Emisă la <?= date('d-m-Y') ?></small>
            <br>
            <span class="paid-stamp"><?= strtoupper(htmlspecialchars($factura['metoda_plata'])) ?></span>
        </div>
    </div>

    <div class="invoice-body">

        <div class="info-grid">
            <div class="info-card">
                <h3>Date client</h3>
                <p>
                    <strong><?= htmlspecialchars($factura['nume'] . " " . $factura['prenume']) ?></strong><br>
                    Email: <?= htmlspecialchars($factura['email']) ?><br>
                    Telefon: <?= htmlspecialchars($factura['telefon']) ?><br>
                    Adresă: <?= htmlspecialchars($factura['adresa']) ?>
                </p>
            </div>

            <div class="info-card">
                <h3>Detalii sejur</h3>
                <p>
                    Camera: <strong><?= htmlspecialchars($factura['tip']) ?></strong><br>
                    Check-in: <?= date('d-m-Y', strtotime($factura['data_cazare'])) ?><br>
                    Check-out: <?= date('d-m-Y', strtotime($factura['data_decazare'])) ?><br>
                    Număr nopți: <?= $numar_nopti ?>
                </p>
            </div>
        </div>

        <h3>Servicii facturate</h3>

        <table>
            <thead>
            <tr>
                <th>Descriere</th>
                <th>Perioadă</th>
                <th>Nopți</th>
                <th>Preț/noapte</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Cazare cameră <?= htmlspecialchars($factura['tip']) ?></td>
                <td>
                    <?= date('d-m-Y', strtotime($factura['data_cazare'])) ?>
                    -
                    <?= date('d-m-Y', strtotime($factura['data_decazare'])) ?>
                </td>
                <td><?= $numar_nopti ?></td>
                <td><?= number_format($pret_noapte, 2) ?> RON</td>
                <td><strong><?= number_format($factura['pret_total'], 2) ?> RON</strong></td>
            </tr>
            </tbody>
        </table>

        <div class="total-box">
            <div class="total-content">
                <span>Total de plată</span>
                <h2><?= number_format($factura['pret_total'], 2) ?> RON</h2>
            </div>
        </div>

        <div class="footer-note">
            Vă mulțumim pentru alegerea Hotel Elegance. Vă rugăm să păstrați această factură pentru evidența rezervării.
        </div>

    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn btn-primary">Printează / Salvează PDF</button>
        <a href="<?= $dashboardLink ?>" class="btn btn-secondary">Înapoi la dashboard</a>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script></body>

</html>