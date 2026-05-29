<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit();
}

$id_utente = $_SESSION['utente_id'];
$tipo = $_POST['tipo'] ?? '';
$data_oggi = date('Y-m-d');
$ora_attuale = date('H:i:s');

try {
    if ($tipo == 'entrata') {
        // Creiamo la riga per oggi
        $sql = "INSERT INTO presenze (id_utente, data, ora_entrata, stato) VALUES (?, ?, ?, 'Presenza')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_utente, $data_oggi, $ora_attuale]);
    } else {
        // Aggiorniamo la riga esistente con l'ora di uscita
        $sql = "UPDATE presenze SET ora_uscita = ? WHERE id_utente = ? AND data = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ora_attuale, $id_utente, $data_oggi]);
    }

    header("Location: dashboard_dipendente.php?notifica=timbratura_" . urlencode($tipo));
    exit();

} catch (PDOException $e) {
    header("Location: dashboard_dipendente.php?notifica=errore");
    exit();
}
?>
