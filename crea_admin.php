<?php
require_once 'db_config.php';

$nome = 'Amministratore';
$codice = 'ADM001';
$email = 'admin@vires.it';
$password = password_hash('password', PASSWORD_BCRYPT);
$ruolo = 'admin';

$sql = "INSERT INTO utenti (nome_completo, codice_identificativo, email, password, ruolo)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nome_completo = VALUES(nome_completo),
        codice_identificativo = VALUES(codice_identificativo),
        password = VALUES(password),
        ruolo = VALUES(ruolo)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nome, $codice, $email, $password, $ruolo]);

echo "Admin creato o aggiornato correttamente.";
?>