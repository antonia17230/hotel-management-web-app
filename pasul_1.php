
<?php
session_start();

// Verificăm dacă utilizatorul este logat și are rolul de staff.
// Doar staff-ul poate accesa acest pas de rezervare internă.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selectează Perioada Sejurului</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f5f0, #efe7dc);
            min-height: 100vh;
            padding-top: 110px;
            color: #3d3128;
        }

        .staff-booking-page {
            padding: 40px 20px;
        }

        .staff-booking-card {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 18px 45px rgba(47, 36, 29, 0.14);
            border: 1px solid rgba(214, 181, 109, 0.22);
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .back-btn {
            background: #f5eee6;
            color: #3d3128;
            border: 1px solid #e2cfad;
            border-radius: 999px;
            padding: 10px 18px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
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

        .date-box {
            background: #fffaf5;
            border: 1px solid rgba(214, 181, 109, 0.22);
            border-radius: 24px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 10px 25px rgba(47, 36, 29, 0.06);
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
            box-shadow: 0 0 0 0.2rem rgba(214, 181, 109, 0.20);
        }

        .btn-next {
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

        .btn-next:hover {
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

        @media (max-width: 768px) {
            .staff-booking-card {
                padding: 30px 20px;
            }

            .page-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .luxury-title {
                font-size: 2.2rem;
            }
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="staff-booking-page">
    <div class="staff-booking-card">

        <div class="page-top">
            <a href="dashboard_staff.php" class="back-btn">
                ← Înapoi la dashboard
            </a>
        </div>

        <h2 class="luxury-title">Selectează Perioada Sejurului</h2>
        <p class="subtitle">
            Alege perioada pentru care staff-ul creează rezervarea.
        </p>

        <-- Formularul trimite perioada aleasă către pasul următor -->
        <form action="pasul_2.php" method="POST">

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="date-box">
                        <label for="dataCazare" class="form-label">Data Cazare</label>
                        <input type="text"
                               id="dataCazare"
                               name="data_cazare"
                               class="flatpickr-input form-control"
                               placeholder="Selectează data de cazare"
                               required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="date-box">
                        <label for="dataDecazare" class="form-label">Data Decazare</label>
                        <input type="text"
                               id="dataDecazare"
                               name="data_decazare"
                               class="flatpickr-input form-control"
                               placeholder="Selectează data de decazare"
                               required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-next">
                Treci la pasul următor →
            </button>
        </form>

        <div class="steps-info">
            Pasul 1 din 3: selectarea perioadei sejurului
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    // Calendar pentru data de cazare
    flatpickr("#dataCazare", {
        minDate: "today",
        dateFormat: "d-m-Y"
    });

    // Calendar pentru data de decazare
    flatpickr("#dataDecazare", {
        minDate: "today",
        dateFormat: "d-m-Y"
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

