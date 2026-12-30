<?php
/**
 * Διαχειρίζεται τα βιβλία στον πίνακα books.
 */
class Book {
    private $conn;

    /**
     * @param mysqli $conn Σύνδεση με τη βάση
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }

    /**
     * Επιστρέφει όλα τα βιβλία με ένδειξη διαθεσιμότητας.
     * Διαθέσιμο = καμία ενεργή κράτηση και κανένας ανοιχτός δανεισμός.
     */
    public function getAllWithAvailability() {
        $sql = "SELECT b.*,
                  NOT EXISTS (SELECT 1 FROM reservations r
                              WHERE r.book_id = b.book_id AND r.status = 'active')
                  AND NOT EXISTS (SELECT 1 FROM loans l
                                  WHERE l.book_id = b.book_id AND l.return_date IS NULL)
                  AS available
                FROM books b
                ORDER BY b.title";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}