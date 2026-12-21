<?php
/**
 * Διαχειρίζεται τους χρήστες στον πίνακα users.
 */
class User {
    private $conn;

    /**
     * @param mysqli $conn Σύνδεση με τη βάση
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }

    /**
     * Βρίσκει έναν χρήστη με βάση το e-mail.
     */
    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Βρίσκει έναν χρήστη με βάση το username.
     */
    public function findByUsername($username) {
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Αποθηκεύει νέο χρήστη, με τον κωδικό σε μορφή hash.
     */
    public function create($username, $email, $password, $role_id) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $username, $email, $hash, $role_id);
        return $stmt->execute();
    }
}