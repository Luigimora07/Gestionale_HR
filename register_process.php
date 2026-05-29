<?php
require_once 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome_completo'];
    $data_n = $_POST['data_nascita'];
    $gen = $_POST['genere'];
    $cod = $_POST['codice_identificativo'];
    $tel = $_POST['telefono'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $conferma = $_POST['conferma_password'];

    if ($pass !== $conferma) {
        echo "Le password non coincidono. <a href='registrazione.php'>Torna indietro</a>";
        exit();
    }

    $password_safe = password_hash($pass, PASSWORD_BCRYPT);

    try {
        $sql = "INSERT INTO utenti (nome_completo, data_nascita, genere, codice_identificativo, telefono, email, password, ruolo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'dipendente')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $data_n, $gen, $cod, $tel, $email, $password_safe]);

        header("Location: login.php?registrato=1");
        exit();
    } catch (PDOException $e) {
        echo "Errore: " . $e->getMessage();
    }
}
?>
