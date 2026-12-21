<?php
// Στοιχειο συνδεσης με τη βαση δεδομενων (πποεπιλογες του Xampp)
$host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'library_db';

// δημιουργια συνδεσης με mySQL
$conn = new mySQLi ($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης:".$conn->connect_error);
}
$conn->set_charset("utf8mb4");

