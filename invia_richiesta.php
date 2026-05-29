<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_utente = $_SESSION['utente_id'];
    $tipo = $_POST['tipo_richiesta'];
    $inizio = $_POST['data_inizio'];
    $fine = $_POST['data_fine'];
    $note = $_POST['note'];

    try {
        $sql = "INSERT INTO ferie (id_utente, tipo_richiesta, data_inizio, data_fine, note, stato) 
                VALUES (?, ?, ?, ?, ?, 'In attesa')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_utente, $tipo, $inizio, $fine, $note]);

        header("Location: dashboard_dipendente.php?notifica=richiesta_inviata");
        exit();
    } catch (PDOException $e) {
        header("Location: dashboard_dipendente.php?notifica=errore");
        exit();
    }
}
?>
