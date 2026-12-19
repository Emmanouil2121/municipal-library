<?php
session_start();

// Διαγραφή των μεταβλητών του session.
$_SESSION = [];

// Διαγραφή του session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Καταστροφή του session.
session_destroy();

// Ανακατεύθυνση στη δημόσια αρχική σελίδα.
header("Location: index.php");
exit;