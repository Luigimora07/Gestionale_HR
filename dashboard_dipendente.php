<?php
session_start();
if (!isset($_SESSION['utente_id'])) {
header("Location: login.php");    
exit();
}
$nome_utente = $_SESSION['nome_completo'] ?? 'Dipendente';
$notifiche = [
    'timbratura_entrata' => [
        'titolo' => 'Entrata registrata',
        'testo' => 'La timbratura di entrata e stata salvata correttamente.'
    ],
    'timbratura_uscita' => [
        'titolo' => 'Uscita registrata',
        'testo' => 'La timbratura di uscita e stata salvata correttamente.'
    ],
    'richiesta_inviata' => [
        'titolo' => 'Richiesta inviata',
        'testo' => 'La richiesta e stata inviata all HR ed e ora in attesa di valutazione.'
    ],
    'errore' => [
        'titolo' => 'Operazione non completata',
        'testo' => 'Si e verificato un problema. Riprova tra poco.'
    ]
];
$notifica = $_GET['notifica'] ?? '';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Riservata Dipendente</title>
    <link rel="stylesheet" href="css_dashboard.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Benvenuto, <?php echo htmlspecialchars($nome_utente); ?></h1>
            <p>Gestione presenze e servizi dipendente</p>
        </header>

        <?php if (isset($notifiche[$notifica])): ?>
            <div class="notification <?php echo $notifica === 'errore' ? 'notification-error' : 'notification-success'; ?>" role="status">
                <strong><?php echo htmlspecialchars($notifiche[$notifica]['titolo']); ?></strong>
                <span><?php echo htmlspecialchars($notifiche[$notifica]['testo']); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid-menu">
            <a href="timbratura.php" class="card">
                <div class="icon">🕒</div>
                <h3>Timbratura</h3>
                <p>Registra entrata o uscita</p>
            </a>

            <a href="richiesta_ferie.php" class="card">
                <div class="icon">📅</div>
                <h3>Ferie e Permessi</h3>
                <p>Invia una nuova richiesta</p>
            </a>

            <a href="calendario_personale.php" class="card">
                <div class="icon">📊</div>
                <h3>Il Mio Calendario</h3>
                <p>Visualizza storico presenze</p>
            </a>

            <a href="report_assenze.php" class="card">
    <div class="icon">📄</div>
    <h3>Report Assenze</h3>
    <p>Scarica o stampa il riepilogo annuale</p>
</a>

            <a href="logout.php" class="card logout">
                <div class="icon">🚪</div>
                <h3>Esci</h3>
                <p>Termina la sessione</p>
            </a>
        </div>
    </div>

</body>
</html>
