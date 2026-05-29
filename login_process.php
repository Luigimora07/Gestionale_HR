<?php
session_start();
require_once 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codice = $_POST['codice_identificativo'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

  
    $stmt = $pdo->prepare("SELECT * FROM utenti WHERE email = ? AND codice_identificativo = ?");
    $stmt->execute([$email, $codice]);
    $utente = $stmt->fetch();

    if ($utente && password_verify($pass, $utente['password'])) {
        // Salviamo i dati importanti nella sessione
        $_SESSION['utente_id'] = $utente['id'];
        $_SESSION['nome_completo'] = $utente['nome_completo'];
        $_SESSION['ruolo'] = $utente['ruolo'];

        if ($utente['ruolo'] == 'admin') {
            header("Location: hr-gestionale.php");
        } else {
            header("Location: dashboard_dipendente.php");
        }
        exit();
    } else {
        header("Location: login.php?errore=1");
        exit();
    }
}
?>
