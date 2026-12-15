<?php

// PDO konekcija i podešavanja MySQL baze.
$host = "localhost";
$dbname = "pobednik_ostaje";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Greška pri povezivanju sa bazom.");
}
return $pdo;
