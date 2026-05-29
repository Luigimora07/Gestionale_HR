<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id']) || $_SESSION['ruolo'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT id, nome_completo, email, codice_identificativo, ruolo FROM utenti WHERE ruolo = 'dipendente'");
$dipendenti = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Anagrafica - HR</title>
    <link rel="stylesheet" href="hr-gestionale.css">
</head>
<body>
    <div class="container">
        <h1>Anagrafica Dipendenti</h1>
        <a href="hr-gestionale.php">Torna alla Dashboard</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Codice</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($dipendenti as $d): ?>
                <tr>
                    <td><?php echo $d['id']; ?></td>
                    <td><?php echo htmlspecialchars($d['nome_completo']); ?></td>
                    <td><?php echo htmlspecialchars($d['email']); ?></td>
                    <td><?php echo htmlspecialchars($d['codice_identificativo']); ?></td>
                    <td>
                        <a href="elimina_utente.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Sicuro di voler eliminare?')">Elimina</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
