<?php
session_start();

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 */
function requireLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: /prototype/login.php");
        exit;
    }
}

/**
 * Ελέγχει αν ο χρήστης έχει τον απαιτούμενο ρόλο.
 *
 * @param int $role_id Ο απαιτούμενος ρόλος.
 */
function requireRole(int $role_id) {
    requireLogin();

    if ((int) ($_SESSION["role_id"] ?? 0) !== $role_id) {
        http_response_code(403);
        exit("Forbidden Action");
    }
}
