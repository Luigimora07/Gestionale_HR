<?php
session_start();
require_once 'db_config.php';

$id = $_SESSION['utente_id'];

// Recupero tutte le assenze dell'utente
$stmt = $pdo->prepare("SELECT * FROM ferie WHERE id_utente = ? ORDER BY data_inizio DESC");
$stmt->execute([$id]);
$assenze = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riepilogo Assenze</title>
    <link rel="stylesheet" href="style_report.css">
</head>
<body>
    <h1>Tutte le mie assenze</h1>
    <p class="info-dipendente">Dipendente: <?php echo $_SESSION['nome_completo']; ?></p>
    
    <div class="container-report">
        <table>
            <tr>
                <th>Tipo</th>
                <th>Inizio</th>
                <th>Fine</th>
                <th>Giorni totali</th>
                <th>Stato</th>
            </tr>

            <?php foreach ($assenze as $a): ?>
            <?php 
                // Calcolo veloce della differenza tra date
                $inizio = new DateTime($a['data_inizio']);
                $fine = new DateTime($a['data_fine']);
                $differenza = $inizio->diff($fine);
                $giorni = $differenza->days + 1; // +1 per includere il giorno stesso
                $stato_class = str_replace(' ', '-', $a['stato']);
            ?>
            <tr>
                <td><?php echo $a['tipo_richiesta']; ?></td>
                <td><?php echo $a['data_inizio']; ?></td>
                <td><?php echo $a['data_fine']; ?></td>
                <td><?php echo $giorni; ?></td>
                <td><span class="stato-badge <?php echo $stato_class; ?>"><?php echo $a['stato']; ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-stampa">Stampa questa pagina</button>
        <a href="dashboard_dipendente.php">Torna indietro</a>
    </div>
</body>
</html>
