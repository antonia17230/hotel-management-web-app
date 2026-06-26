<?php
include 'db.php'; // Conectare la baza de date
$servername = "localhost";
$username = "root";
$password = "";
$database = "management_hotelier";

$conn= new mysqli($servername, $username, $password, $database);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';

    if ($password !== $confirm_password) {
        $error = "Parolele nu se potrivesc!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Numele de utilizator există deja!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "A apărut o eroare. Te rugăm să încerci din nou.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=500">

    <style>
        .register-wrapper{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            background:linear-gradient(135deg,#f8f5f0,#efe7dc);
        }

        .register-card{
            width:480px;
            max-width:100%;
            background:white;
            padding:40px;
            border-radius:28px;
            box-shadow:0 20px 40px rgba(0,0,0,0.12);
        }

        .register-card input,
        .register-card select,
        .register-card button{
            width:100%;
        }
    </style>
</head>

<body>

<div class="register-wrapper">
    <div class="register-card">

        <h2 class="luxury-title text-center mb-4">Înregistrare</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nume de utilizator</label>
                <input type="text" name="username" class="form-control" placeholder="Introdu numele de utilizator" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Parolă</label>
                <input type="password" name="password" class="form-control" placeholder="Introdu parola" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmă parola</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Reintrodu parola" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alege rolul</label>
                <select name="role" class="form-select" required>
                    <option value="client">Client</option>
                    <option value="staff">Personal Hotel</option>
                </select>
            </div>

            <button type="submit" class="btn luxury-btn mt-3">
                Înregistrează-te
            </button>
        </form>

        <p class="mt-4 text-center">
            Ai deja cont?
            <a href="login.php" class="luxury-link">Autentifică-te aici</a>
        </p>

    </div>
</div>

</body>
</html>