<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['utente_id'];

$stmt = $pdo->prepare("SELECT * FROM presenze WHERE id_utente = ? ORDER BY data DESC");
$stmt->execute([$id]);
$tutte_le_presenze = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le mie timbrature</title>
    <link rel="stylesheet" href="css_dashboard.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Storico Presenze</h1>
            <p>Consulta le ultime timbrature registrate</p>
        </header>

        <a href="dashboard_dipendente.php">Torna alla Home</a>

        <div class="table-container">
            <table>
                <tr>
                    <th>Data</th>
                    <th>Entrata</th>
                    <th>Uscita</th>
                </tr>

                <?php foreach ($tutte_le_presenze as $riga): ?>
                <tr>
                    <td><?php echo $riga['data']; ?></td>
                    <td><?php echo $riga['ora_entrata']; ?></td>
                    <td><?php echo $riga['ora_uscita'] ? $riga['ora_uscita'] : 'Non ancora uscita'; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
