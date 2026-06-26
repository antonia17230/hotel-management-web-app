<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

$cautare = isset($_GET['cautare']) ? $_GET['cautare'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "
SELECT 
    c.clientID,
    c.nume,
    c.prenume,
    c.telefon,
    c.email,
    c.adresa,
    c.notite,
    MAX(r.data_cazare) as ultima_cazare,
    MAX(r.data_decazare) as ultima_decazare
FROM clienti c
LEFT JOIN rezervari r ON c.clientID = r.clientID
WHERE 1=1
";

$params = [];

if (!empty($cautare)) {
    $sql .= " AND (c.nume LIKE ? OR c.prenume LIKE ? OR c.email LIKE ? OR c.telefon LIKE ?)";
    $params[] = "%$cautare%";
    $params[] = "%$cautare%";
    $params[] = "%$cautare%";
    $params[] = "%$cautare%";
}

$sql .= " GROUP BY c.clientID ORDER BY c.nume ASC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Clienți - Staff</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<style>
    body {
        background: linear-gradient(135deg, #f8f5f0, #efe7dc);
        padding-top: 110px;
    }

    .clients-page {
        padding: 45px 20px;
    }

    .clients-card {
        max-width: 1300px;
        margin: 0 auto;
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 18px 45px rgba(47,36,29,0.14);
        border: 1px solid rgba(214,181,109,0.22);
    }

    .clients-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3rem;
        color: #3d3128;
        text-align: center;
        margin-bottom: 30px;
    }

    .filter-box {
        background: #fcfaf7;
        border-radius: 24px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid rgba(214,181,109,0.18);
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
    }

    .btn-client {
        background: linear-gradient(135deg,#e7d2ae,#d6b56d);
        color: #3d3128;
        border: none;
        border-radius: 999px;
        padding: 9px 18px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .btn-client:hover {
        color: #3d3128;
        transform: translateY(-2px);
    }

    .btn-reset {
        background: transparent;
        border: 1px solid #d6b56d;
        color: #3d3128;
        border-radius: 999px;
        padding: 10px 18px;
        text-decoration: none;
        font-weight: 600;
    }
</style>
<body>

<?php include 'navbar.php'; ?>

<div class="clients-page">
    <div class="clients-card">

        <h1 class="clients-title">Clienți înregistrați</h1>

        <form method="GET" class="filter-box">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Caută client</label>
                    <input type="text" name="cautare" class="form-control"
                           placeholder="Nume, prenume, email sau telefon"
                           value="<?= htmlspecialchars($cautare) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status cazare</label>
                    <select name="status" class="form-select">
                        <option value="">Toți</option>
                        <option value="cazat" <?= $status_filter == 'cazat' ? 'selected' : '' ?>>Cazat</option>
                        <option value="viitor" <?= $status_filter == 'viitor' ? 'selected' : '' ?>>Rezervare viitoare</option>
                        <option value="fost" <?= $status_filter == 'fost' ? 'selected' : '' ?>>Fost client</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn-client w-100">Filtrează</button>
                </div>

                <div class="col-md-12 text-end">
                    <a href="clienti.php" class="btn-reset">Resetează filtrele</a>
                </div>

            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                <tr>
                    <th>Nume client</th>
                    <th>Telefon</th>
                    <th>Email</th>
                    <th>Adresă</th>
                    <th>Status cazare</th>
                    <th>Notițe</th>
                    <th>Acțiuni</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $today = date('Y-m-d');

                    if ($row['ultima_cazare'] && $row['ultima_cazare'] <= $today && $row['ultima_decazare'] >= $today) {
                        $status_key = 'cazat';
                        $status_client = '<span class="badge bg-primary">Cazat</span>';
                    } elseif ($row['ultima_cazare'] && $row['ultima_cazare'] > $today) {
                        $status_key = 'viitor';
                        $status_client = '<span class="badge bg-warning text-dark">Rezervare viitoare</span>';
                    } else {
                        $status_key = 'fost';
                        $status_client = '<span class="badge bg-secondary">Fost client</span>';
                    }

                    if (!empty($status_filter) && $status_filter != $status_key) {
                        continue;
                    }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nume'] . ' ' . $row['prenume']) ?></td>
                        <td><?= htmlspecialchars($row['telefon']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['adresa']) ?></td>
                        <td><?= $status_client ?></td>
                        <td class="note-cell">
                            <?= !empty($row['notite']) ? nl2br(htmlspecialchars($row['notite'])) : '<span class="text-muted">Fără notițe</span>' ?>
                        </td>
                        <td>
                            <a href="scrie_notita.php?clientID=<?= $row['clientID'] ?>" class="btn-client btn-sm">
                                Scrie notiță
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="staff_dashboard.php" class="btn-client w-100 mt-3 text-center">
            Înapoi la Dashboard
        </a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>