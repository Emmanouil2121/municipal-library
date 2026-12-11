<?php
session_start();

require_once __DIR__ . '/includes/db.php';

$message = "";

// Έλεγχος υποβολής της φόρμας σύνδεσης.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Έλεγχος εγκυρότητας στοιχείων.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 100
        || empty($password)) {

        $message = "Συμπληρώστε σωστά τα στοιχεία σας.";

    } else {
        try {
            $db = new Database();
            $conn = $db->connect();

            // Αναζήτηση χρήστη με βάση το email.
            $stmt = $conn->prepare(
                "SELECT user_id, username, password_hash, role_id
                 FROM users WHERE email = ?"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            // Έλεγχος του κωδικού πρόσβασης.
            if ($user && password_verify(
                $password, $user["password_hash"]
            )) {

                // Δημιουργία ασφαλέστερου session.
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role_id"] = $user["role_id"];

                // Μεταφορά στο dashboard.
                header("Location: dashboard.php");
                exit;

            } else {
                $message = "Λανθασμένο email ή password.";
            }

            $stmt->close();
            $conn->close();

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $message = "Παρουσιάστηκε σφάλμα σύνδεσης.";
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
    <title>Σύνδεση</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Σύνδεση</h1>

    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

    <form method="post" action="login.php" id="loginForm">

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
                <input type="password" name="password" required>
            </label>
        </p>

        <button type="submit">Σύνδεση</button>

    </form>

    <p>
        Δεν έχετε λογαριασμό;
        <a href="register.php">Εγγραφή</a>
    </p>

    <script>
        document.getElementById("loginForm")
            .addEventListener("submit", function(event) {

                const email = this.elements.email.value.trim();
                const password = this.elements.password.value;

                if (email === "" || password === "") {
                    alert("Συμπληρώστε όλα τα πεδία.");
                    event.preventDefault();
                }
            });
    </script>

</body>
</html>
