<?php
include 'db.php';
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "management_hotelier";

$conn = new mysqli($servername, $username, $password, $database);

// Verificăm dacă utilizatorul este autentificat și are rolul de "staff"
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

// Verificăm dacă există clientID în URL
if (!isset($_GET['clientID'])) {
    echo "ID-ul clientului nu a fost găsit!";
    exit();
}

$clientID = $_GET['clientID'];

// Preluăm informațiile clientului
$sql_client = "SELECT * FROM clienti WHERE clientID = ?";
$stmt = $conn->prepare($sql_client);
$stmt->bind_param("i", $clientID);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();
$stmt->close();

// Dacă clientul nu există
if (!$client) {
    echo "Clientul nu a fost găsit!";
    exit();
}

// Dacă formularul a fost trimis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notita = $_POST['notita'];

    // Inserăm notița în baza de date
    $sql_notita = "UPDATE clienti SET notite = ? WHERE clientID = ?";
    $stmt_notita = $conn->prepare($sql_notita);
    $stmt_notita->bind_param("si", $notita, $clientID);

    if ($stmt_notita->execute()) {
        $mesaj_success = "Notița a fost salvată cu succes!";
    } else {
        $mesaj_error = "A apărut o eroare la salvarea notiței!";
    }
    $stmt_notita->close();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scrie o Notiță - Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-box form-box">
    <h2 class="luxury-title text-center mb-4">Scrie o Notiță pentru Clientul <?= htmlspecialchars($client['nume'] . ' ' . $client['prenume']) ?></h2>
    <?php if (isset($mesaj_success)) { ?>
        <div class="alert alert-success text-center">
            <?= $mesaj_success ?>
        </div>
    <?php } ?>

    <?php if (isset($mesaj_error)) { ?>
        <div class="alert alert-danger text-center">
            <?= $mesaj_error ?>
        </div>
    <?php } ?>


    <form method="POST">
        <div class="mb-4">
            <label for="notita" class="form-label">Notiță</label>
            <textarea name="notita" id="notita" class="form-control" rows="5" placeholder="Adaugă o notiță despre client" required></textarea>
        </div>

        <button type="submit" class="btn luxury-btn w-100"">Salvează Notița</button>
    </form>

    <!-- Butonul pentru a te întoarce la pagina "clienti.php" -->
    <a href="clienti.php" class="btn luxury-btn-outline w-100 mt-3"">Înapoi la Clienți</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
