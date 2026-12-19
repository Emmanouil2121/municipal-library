<?php
require_once __DIR__ . '/includes/db.php';

$message = "";
$registered = false;

// Έλεγχος υποβολής της φόρμας.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role_id = (int) ($_POST["role_id"] ?? 0);
    $code = trim($_POST["code"] ?? "");

    // Έλεγχος εγκυρότητας πεδίων.
    if (mb_strlen($username, "UTF-8") < 3
        || mb_strlen($username, "UTF-8") > 50) {
        $message = "Το username πρέπει να έχει 3-50 χαρακτήρες.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
              || strlen($email) > 100) {
        $message = "Μη έγκυρο email.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $message = "Το password πρέπει να έχει 8-72 bytes.";

    } elseif (!in_array($role_id, [1, 2], true)) {
        $message = "Μη έγκυρος ρόλος.";

    } elseif (
        ($role_id === 1 && $code !== "MEMB2026") ||
        ($role_id === 2 && $code !== "LIBR2026")
    ) {
        $message = "Λανθασμένος κωδικός εγγραφής.";

    } else {
        try {
            $db = new Database();
            $conn = $db->connect();

            // Έλεγχος αν υπάρχει ήδη το email.
            $stmt = $conn->prepare(
                "SELECT user_id FROM users WHERE email = ?"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "Το email χρησιμοποιείται ήδη.";
                $stmt->close();

            } else {
                $stmt->close();

                // Ασφαλής αποθήκευση του password.
                $password_hash = password_hash(
                    $password, PASSWORD_DEFAULT
                );

                // Καταχώριση χρήστη στη βάση.
                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (username, email, password_hash, role_id)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssi",
                    $username,
                    $email,
                    $password_hash,
                    $role_id
                );

                $stmt->execute();
                $message = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
                $registered = true;

                $stmt->close();
            }

            $conn->close();

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $message = "Η εγγραφή απέτυχε. Δοκιμάστε ξανά.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Εγγραφή</h1>

    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

    <?php if ($registered): ?>
        <p><a href="login.php">Μετάβαση στη σύνδεση</a></p>
    <?php endif; ?>

    <form method="post" action="register.php"
          id="registerForm">

        <p>
            <label>
                Username:
                <input type="text" name="username"
                       minlength="3" maxlength="50" required>
            </label>
        </p>

        <p>
            <label>
                Email:
                <input type="email" name="email"
                       maxlength="100" required>
            </label>
        </p>

        <p>
            <label>
                Password:
                <input type="password" name="password"
                       minlength="8" required>
            </label>
        </p>

        <p>
            <label>
                Ρόλος:
                <select name="role_id" required>
                    <option value="1">Μέλος</option>
                    <option value="2">Βιβλιοθηκονόμος</option>
                </select>
            </label>
        </p>

        <p>
            <label>
                Κωδικός εγγραφής:
                <input type="password" name="code" required>
            </label>
        </p>

        <button type="submit">Εγγραφή</button>

    </form>

    <script>
        // Έλεγχος εγκυρότητας στον browser.
        document.getElementById("registerForm")
            .addEventListener("submit", function(event) {

                const username =
                    this.elements.username.value.trim();

                const password =
                    this.elements.password.value;

                const bytes =
                    new TextEncoder().encode(password).length;

                const usernameLength = Array.from(username).length;

                if (usernameLength < 3 || usernameLength > 50) {
                    alert("Το username πρέπει να έχει 3-50 χαρακτήρες.");
                    event.preventDefault();

                } else if (bytes < 8 || bytes > 72) {
                    alert("Μη αποδεκτό μήκος password.");
                    event.preventDefault();
                }
            });
    </script>

</body>
</html>
