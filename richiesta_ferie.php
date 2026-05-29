<?php
session_start();
if (!isset($_SESSION['utente_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Richiesta Ferie</title>
    <link rel="stylesheet" href="css_ferie.css">
</head>
<body>
    <div class="container">
        <form action="invia_richiesta.php" method="POST">
            <h2>Nuova Richiesta</h2>
            
            <label for="tipo_richiesta">Tipo di assenza</label>
            <select id="tipo_richiesta" name="tipo_richiesta" required>
                <option value="ferie">Ferie Annuali</option>
                <option value="permesso">Permesso Retribuito</option>
                <option value="malattia">Malattia</option>
            </select>

            <div class="grid-date">
                <div>
                    <label for="data_inizio">Inizio</label>
                    <input type="date" id="data_inizio" name="data_inizio" required>
                </div>
                <div>
                    <label for="data_fine">Fine</label>
                    <input type="date" id="data_fine" name="data_fine" required>
                </div>
            </div>

            <label for="note">Note Motivazione</label>
            <textarea id="note" name="note" rows="4"></textarea>

            <div class="form-footer">
                <input type="submit" value="Invia Richiesta" class="btn-send">
                <a href="dashboard_dipendente.php" class="link-back">Annulla</a>
            </div>
        </form>
    </div>
</body>
</html>