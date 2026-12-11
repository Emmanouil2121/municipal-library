<?php
require_once __DIR__ . '/../includes/auth.php';

// Πρόσβαση μόνο για βιβλιοθηκονόμους.
requireRole(2);
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Διαχείριση κρατήσεων</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Διαχείριση κρατήσεων</h1>

    <p>Η λειτουργία θα υλοποιηθεί στο Β' Μέρος.</p>

    <p><a href="../dashboard.php">Επιστροφή στο Dashboard</a></p>

</body>
</html>
