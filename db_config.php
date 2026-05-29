<?php
/*
    CONFIGURAZIONE DATABASE

    In locale con XAMPP di solito vanno bene questi dati:
    host = localhost
    database = gestionale_hr
    user = root
    password = vuota

    Su InfinityFree devi sostituire i dati qui sotto con quelli
    che trovi nel pannello: Control Panel > MySQL Databases.
*/

$usa_infinityfree = true;

if ($usa_infinityfree) {
    $host = 'sql113.infinityfree.com';
    $db   = 'if0_41856554_gestionale_hr';
    $user = 'if0_41856554';
    $pass = '0212Luigi';
} else {
    $host = 'localhost';
    $db   = 'gestionale_hr';
    $user = 'root';
    $pass = '';
}

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Errore di connessione al database: " . $e->getMessage());
}
?>
