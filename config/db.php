<?php
$host = 'localhost';
$db   = 'my_oscardicembri'; // Ricordati di cambiare su Altervista
$user = 'oscardicembri';
$pass = '';
$charset = 'utf8mb4'; // Meglio di utf8 perché supporta le emoji

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Evita di doverlo scrivere in ogni query
    PDO::ATTR_EMULATE_PREPARES   => false, // Più sicuro contro le SQL injection
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In produzione non mostrare l'errore esatto per sicurezza, ma per ora ci serve
    die("Errore di connessione al database: " . $e->getMessage());
}
?>