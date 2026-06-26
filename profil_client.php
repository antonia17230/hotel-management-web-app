

<?php
session_start();
include 'db.php';

/** @var mysqli $conn */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION['user_id'];
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $adresa = $_POST['adresa'];

    $stmt = $conn->prepare("SELECT * FROM clienti WHERE user_id = ? LIMIT 1");
    $stmt->execute([$userID]);
    $clientExistent = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($clientExistent) {
        $stmt = $conn->prepare("
            UPDATE clienti 
            SET nume = ?, prenume = ?, telefon = ?, email = ?, adresa = ?
            WHERE user_id = ?
        ");
        $stmt->execute([$nume, $prenume, $telefon, $email, $adresa, $userID]);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO clienti (user_id, nume, prenume, telefon, email, adresa)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userID, $nume, $prenume, $telefon, $email, $adresa]);
    }

    $mesaj = "Datele au fost salvate cu succes!";
}

$stmt = $conn->prepare("SELECT * FROM clienti WHERE user_id = ? LIMIT 1");
$stmt->execute([$userID]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

$stmtUser = $conn->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
$stmtUser->execute([$userID]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$numeVal = $client['nume'] ?? '';
$prenumeVal = $client['prenume'] ?? '';
$telefonVal = $client['telefon'] ?? '';
$emailVal = $client['email'] ?? ($user['username'] ?? '');
$adresaVal = $client['adresa'] ?? '';
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Profilul meu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="profile-page">
    <div class="profile-card">

        <h2 class="luxury-title text-center mb-2">Profilul meu</h2>
        <p class="text-center text-muted mb-4">
            Completează sau actualizează datele personale asociate contului tău.
        </p>

        <?php if ($mesaj != "") { ?>
            <div class="alert alert-success text-center">
                <?= htmlspecialchars($mesaj) ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Nume</label>
                    <input type="text" name="nume" class="form-control" value="<?= htmlspecialchars($numeVal) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prenume</label>
                    <input type="text" name="prenume" class="form-control" value="<?= htmlspecialchars($prenumeVal) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="telefon" class="form-control" value="<?= htmlspecialchars($telefonVal) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($emailVal) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Adresă</label>
                    <input type="text" name="adresa" class="form-control" value="<?= htmlspecialchars($adresaVal) ?>" required>
                </div>

                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn luxury-btn px-5">
                        Salvează modificările
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>