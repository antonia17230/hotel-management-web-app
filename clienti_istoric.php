<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "management_hotelier";

$conn = new mysqli($servername, $username, $password, $database);

$sql = "
    SELECT 
        clienti.clientID,
        clienti.nume,
        clienti.prenume,
        clienti.telefon,
        clienti.email,
        COUNT(rezervari.rezervariID) as nr_rezervari,
        MAX(rezervari.data_decazare) as ultima_decazare
    FROM clienti
    JOIN rezervari ON clienti.clientID = rezervari.clientID
    WHERE rezervari.data_decazare < CURDATE()
    GROUP BY clienti.clientID
    ORDER BY ultima_decazare DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Clienți Istoric - Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body{
            background: linear-gradient(135deg,#f8f5f0,#efe7dc);
            padding-top:110px;
        }

        .history-page{
            padding:40px 20px;
        }

        .history-card{
            max-width:1250px;
            margin:auto;
            background:white;
            border-radius:32px;
            padding:40px;
            box-shadow:0 18px 45px rgba(47,36,29,0.14);
            border:1px solid rgba(214,181,109,0.22);
        }

        .history-title{
            font-family:'Cormorant Garamond', serif;
            font-size:3rem;
            text-align:center;
            color:#3d3128;
            margin-bottom:35px;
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

        .badge-history{
            background:linear-gradient(135deg,#e7d2ae,#d6b56d);
            color:#3d3128;
            border-radius:999px;
            padding:8px 14px;
            font-weight:700;
            font-size:13px;
        }

        .btn-back{
            display:inline-block;
            width:100%;
            text-align:center;
            margin-top:25px;
            padding:14px;
            border:none;
            border-radius:999px;
            background:linear-gradient(135deg,#e7d2ae,#d6b56d);
            color:#3d3128;
            font-weight:700;
            text-decoration:none;
        }

        .btn-back:hover{
            transform:translateY(-2px);
            color:#3d3128;
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="history-page">
    <div class="history-card">

        <h1 class="history-title">Istoric Clienți</h1>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                <tr>
                    <th>Nume</th>
                    <th>Prenume</th>
                    <th>Telefon</th>
                    <th>Email</th>
                    <th>Nr. rezervări</th>
                    <th>Ultima decazare</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nume']) ?></td>
                        <td><?= htmlspecialchars($row['prenume']) ?></td>
                        <td><?= htmlspecialchars($row['telefon']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <span class="badge-history">
                                <?= $row['nr_rezervari'] ?>
                            </span>
                        </td>
                        <td><?= date('d-m-Y', strtotime($row['ultima_decazare'])) ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>

        <a href="staff_dashboard.php" class="btn-back">
            Înapoi la Dashboard
        </a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>