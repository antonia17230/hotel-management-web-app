<?php
session_start();
include 'db.php';
/** @var mysqli $conn */
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'staff') {
            header("Location: staff_dashboard.php");
        } else {
            header("Location: camere.php");
        }
        exit;
    } else {
        $error = "Date de autentificare incorecte!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=500">
</head>
<style>
    .login-wrapper{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:20px;
    }

    .login-card{
        width:450px;
        max-width:100%;
        background:white;
        padding:40px;
        border-radius:28px;
        box-shadow:0 20px 40px rgba(0,0,0,0.12);
    }

    .login-card input{
        width:100%;
    }

    .login-card button{
        width:100%;
    }
</style>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <h2 class="luxury-title text-center mb-4">Autentificare</h2>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger text-center">
                <?= $error ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nume de utilizator</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Introdu numele de utilizator"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Parolă</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Introdu parola"
                       required>
            </div>

            <button type="submit" class="btn luxury-btn login-btn">
                Autentificare
            </button>

        </form>

        <p class="text-center mt-4">
            Nu ai cont?
            <a href="register.php" class="luxury-link">
                Înregistrează-te aici
            </a>
        </p>

    </div>

</div>

</body>
</html>