<?php
/**
 * Κλάση για τη σύνδεση με τη βάση δεδομένων.
 */
class Database {
    /**
     * Ανοίγει μια νέα σύνδεση.
     *
     * @return mysqli Η σύνδεση με τη βάση library.
     */
    public function connect() {
        $conn = new mysqli("localhost", "root", "", "library");
        $conn->set_charset("utf8mb4");
        return $conn;
    }
}