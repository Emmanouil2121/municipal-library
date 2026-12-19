<?php
session_start();
$isLoggedIn = isset($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη</h1>

        <nav>
            <a href="index.php">Αρχική</a>
            <a href="#about">Η βιβλιοθήκη μας</a>
            <a href="#location">Τοποθεσία</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Αποσύνδεση</a>
            <?php else: ?>
                <a href="login.php">Σύνδεση</a>
                <a href="register.php">Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <section class="hero">
            <h2>Καλώς ήρθατε στη βιβλιοθήκη μας</h2>

            <p>Ένας κόσμος γνώσης, πολιτισμού
               και δημιουργικότητας σας περιμένει.</p>

            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">Μετάβαση στο Dashboard</a>
            <?php else: ?>
                <a href="register.php">Γίνετε μέλος</a>
            <?php endif; ?>
        </section>

        <section id="about">
            <h2>Σχετικά με τη βιβλιοθήκη</h2>

            <p>
                Η δημοτική βιβλιοθήκη αποτελεί έναν
                χώρο γνώσης, εκπαίδευσης και πολιτισμού.
                Στόχος της είναι η πρόσβαση όλων των
                πολιτών στη γνώση και την ανάγνωση.
            </p>

            <h3>Οι υπηρεσίες μας</h3>

            <ul>
                <li>Κατάλογος βιβλίων</li>
                <li>Κρατήσεις βιβλίων</li>
                <li>Δανεισμός βιβλίων</li>
                <li>Χώρος ανάγνωσης και μελέτης</li>
            </ul>
        </section>

        <section id="location">
            <h2>Πού θα μας βρείτε</h2>

            <div id="map"></div>
        </section>

    </main>

    <footer>
        <p>
            &copy; 2026 Δημοτική Βιβλιοθήκη
        </p>
    </footer>
      <!-- Leaflet JavaScript -->
      <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

      <!-- JavaScript χάρτη -->
      <script src="js/map.js"></script>

</body>
</html>
