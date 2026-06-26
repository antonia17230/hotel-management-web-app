<?php
session_start();
/** @var mysqli $conn */

include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit;
}

$stmt = $conn->query("SELECT * FROM mesaje_contact ORDER BY data_trimitere DESC");

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Mesaje Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
        background: linear-gradient(135deg, #f8f5f0, #efe7dc);
        padding-top: 110px;
    }

    .messages-page {
        padding: 45px 20px;
    }

    .messages-card {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 18px 45px rgba(47,36,29,0.14);
        border: 1px solid rgba(214,181,109,0.22);
    }

    .messages-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3rem;
        color: #3d3128;
        text-align: center;
        margin-bottom: 30px;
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

    .btn-message {
        background: linear-gradient(135deg,#e7d2ae,#d6b56d);
        color: #3d3128;
        border: none;
        border-radius: 999px;
        padding: 8px 16px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .btn-message:hover {
        color: #3d3128;
        transform: translateY(-2px);
    }
    .email-link {
        color: #3d3128;
        font-weight: 600;
        text-decoration: none;
    }

    .email-link:hover {
        color: #b8914b;
        text-decoration: underline;
    }
</style>
<body>

<?php include 'navbar.php'; ?>

<div class="messages-page">
    <div class="messages-card">

        <h1 class="messages-title">Mesaje de la clienți</h1>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                <tr>
                    <th>Nume</th>
                    <th>Email</th>
                    <th>Mesaj</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Acțiuni</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nume']) ?></td>
                        <td>
                            <a href="mailto:<?= htmlspecialchars($row['email']) ?>?subject=Raspuns Hotel Elegance"
                               class="email-link">
                                <?= htmlspecialchars($row['email']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['mesaj']) ?></td>
                        <td><?= $row['data_trimitere'] ?></td>

                        <td>
                            <?php if ($row['status'] == 'nou') { ?>
                                <span class="badge bg-danger">Nou</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Citit</span>
                            <?php } ?>
                        </td>

                        <td>
                            <?php if ($row['status'] == 'nou') { ?>
                                <a href="marcheaza_citit.php?id=<?= $row['id'] ?>" class="btn-message">
                                    Marchează citit
                                </a>
                            <?php } else { ?>
                                <span class="text-muted">—</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>