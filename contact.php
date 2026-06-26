<?php
session_start();
/** @var mysqli $conn */
include 'db.php';

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST['nume'];
    $email = $_POST['email'];
    $mesaj = $_POST['mesaj'];

    $stmt = $conn->prepare("INSERT INTO mesaje_contact (nume, email, mesaj) VALUES (?, ?, ?)");
    $stmt->execute([$nume, $email, $mesaj]);

    $success = "Mesajul a fost trimis cu succes!";
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Contact - Hotel Elegance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=20">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="contact-profile-page">
    <div class="contact-profile-card">

        <h2 class="luxury-title text-center mb-2">Contact Hotel Elegance</h2>
        <p class="text-center text-muted mb-4">Trimite-ne un mesaj și revenim cât mai curând.</p>

        <?php if ($success != "") { ?>
            <div class="alert alert-success text-center">
                <?= $success ?>
            </div>
        <?php } ?>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="info-box">
                    <h5>📍 Adresă</h5>
                    <p>Strada Lalelelor nr. 25, Cluj-Napoca</p>
                </div>

                <div class="info-box">
                    <h5>✉️ Email</h5>
                    <p>contact@hotelelegance.ro</p>
                </div>

                <div class="info-box">
                    <h5>📞 Telefon</h5>
                    <p>+40 745 123 456</p>
                </div>

                <div class="info-box">
                    <h5>🕒 Program</h5>
                    <p>Luni - Duminică: 08:00 - 22:00</p>
                </div>
            </div>

            <div class="col-md-7">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nume</label>
                        <input type="text" name="nume" class="form-control" placeholder="Numele tău" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@email.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Mesaj</label>
                        <textarea name="mesaj" class="form-control" rows="5" placeholder="Scrie mesajul tău..." required></textarea>
                    </div>

                    <button type="submit" class="btn luxury-btn w-100">
                        Trimite mesaj
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>