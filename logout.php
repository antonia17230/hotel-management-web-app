<?php
session_start();

// Distruge sesiunea
session_destroy();

header("Location: login.php"); // Redirecționează utilizatorul înapoi la login
exit;
?>
