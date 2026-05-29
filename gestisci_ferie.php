<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id']) || $_SESSION['ruolo'] !== 'admin') {
    die("Accesso negato.");
}

if (isset($_GET['id']) && isset($_GET['azione'])) {
    $id_richiesta = $_GET['id'];
    $azione = $_GET['azione'];

    if ($azione === 'approva') {
        $nuovo_stato = 'Approvata';
    } elseif ($azione === 'rifiuta') {
        $nuovo_stato = 'Rifiutata';
    } else {
        die("Azione non valida.");
    }

    try {
        $sql = "UPDATE ferie SET stato = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nuovo_stato, $id_richiesta]);

        header("Location: hr-gestionale.php");
        exit();

    } catch (PDOException $e) {
        echo "Errore durante l'aggiornamento: " . $e->getMessage();
    }
} else {
    echo "Dati mancanti.";
}
?>