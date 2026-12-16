<?php
// Ρυθμίσεις σύνδεσης βάσης δεδομένων και σταθερές εφαρμογής
define('DB_HOST', 'localhost');
define('DB_NAME', 'municipal_library');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Δημοτική Βιβλιοθήκη');

// Ειδικοί κωδικοί εγγραφής (Α' Μέρος)
define('CODE_MEMBER', 'MEMB2026');
define('CODE_LIBRARIAN', 'LIBR2026');

// Σταθερές ρόλων (αντιστοιχούν στον πίνακα roles)
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    exit('Σφάλμα σύνδεσης στη βάση δεδομένων.');
}