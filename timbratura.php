<?php
session_start();

if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit();
}

$data_oggi = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timbratura Virtuale</title>
    <link rel="stylesheet" href="css_timbratura.css">
</head>
<body>
    <div class="container">
        <form action="salva_timbrata.php" method="POST">
            <h2>Timbratura Virtuale</h2>
            
            <div class="orologio-box">
                <p class="data-testo">Data: <?php echo $data_oggi; ?></p>
                <p id="orologio">00:00:00</p>
            </div>

            <label for="tipo">Tipo Movimento:</label>
            <select id="tipo" name="tipo" required>
                <option value="entrata">Entrata</option>
                <option value="uscita">Uscita</option>
            </select>

            <div class="form-footer">
                <input type="submit" value="Registra Timbrata" class="btn-submit">
                <a href="dashboard_dipendente.php" class="cancel-link">Annulla</a>
            </div>
        </form>
    </div>

    <script>
        setInterval(() => {
            const now = new Date();
            document.getElementById('orologio').textContent = now.toLocaleTimeString();
        }, 1000);
    </script>
</body>
</html>
