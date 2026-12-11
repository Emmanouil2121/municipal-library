<?php
require_once __DIR__ . '/includes/auth.php';

// Έλεγχος σύνδεσης χρήστη.
requireLogin();

$role_id = (int) $_SESSION["role_id"];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>Δημοτική Βιβλιοθήκη</h2>

        <?php if ($role_id === 1): ?>

            <p>Μενού μέλους</p>

            <a href="dashboard.php">Αρχική</a>
            <a href="member/catalog.php">Κατάλογος βιβλίων</a>
            <a href="member/reservations.php">Οι κρατήσεις μου</a>
            <a href="member/loans.php">Οι δανεισμοί μου</a>

        <?php elseif ($role_id === 2): ?>

            <p>Μενού βιβλιοθηκονόμου</p>

            <a href="dashboard.php">Αρχική</a>
            <a href="librarian/books.php">Διαχείριση βιβλίων</a>
            <a href="librarian/reservations.php">Διαχείριση κρατήσεων</a>
            <a href="librarian/loans.php">Διαχείριση δανεισμών</a>

        <?php endif; ?>

        <a class="logout" href="logout.php">Αποσύνδεση</a>

    </aside>

    <main class="dashboard-content">

        <h1>Dashboard</h1>

        <section class="welcome-card">

            <h2>Καλώς ήρθες,
                <?php echo htmlspecialchars(
                    $_SESSION["username"],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>!
            </h2>

            <p>Ρόλος:
                <?php echo $role_id === 1
                    ? "Μέλος"
                    : "Βιβλιοθηκονόμος"; ?>
            </p>

            <p>
                Καλώς ήρθες στο ηλεκτρονικό σύστημα
                της δημοτικής βιβλιοθήκης.
                Χρησιμοποίησε το μενού για την
                πλοήγησή σου στην εφαρμογή.
            </p>

        </section>

    </main>

</div>

</body>
</html>
