<?php
session_start();
require_once 'db_config.php';

if ($_SESSION['ruolo'] === 'admin' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM utenti WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: lista_dipendenti.php");
exit();