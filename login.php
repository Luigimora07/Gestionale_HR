<?php
session_start();
require_once 'google_config.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css_login.css">
    <?php if (google_login_enabled()): ?>
        <script src="https://accounts.google.com/gsi/client" async defer></script>
    <?php endif; ?>
</head>
<body>
   <form action="login_process.php" method="POST">
    <h2>Login per Vires</h2>
    
    <?php if(isset($_GET['errore'])): ?>
        <p class="alert alert-error">Dati errati, riprova.</p>
    <?php endif; ?>

    <?php if(isset($_GET['registrato'])): ?>
        <p class="alert alert-success">Registrazione completata, ora puoi accedere.</p>
    <?php endif; ?>

    <?php if(isset($_GET['google_error'])): ?>
        <p class="alert alert-error">Accesso con Google non disponibile. Controlla la configurazione o riprova.</p>
    <?php endif; ?>

    <label for="codice_identificativo">Codice Identificativo:</label>
    <input type="text" id="codice_identificativo" name="codice_identificativo" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    
    <div class="form-actions">
        <input type="submit" value="Accedi">
        <input type="reset" value="Reset">
    </div>

    <div class="auth-divider"><span>oppure</span></div>

    <?php if (google_login_enabled()): ?>
        <div id="g_id_onload"
             data-client_id="<?php echo htmlspecialchars(GOOGLE_CLIENT_ID, ENT_QUOTES, 'UTF-8'); ?>"
             data-login_uri="google_auth_process.php"
             data-auto_prompt="false">
        </div>
        <div class="google-button-wrapper">
            <div class="g_id_signin"
                 data-type="standard"
                 data-shape="rectangular"
                 data-theme="outline"
                 data-text="continue_with"
                 data-size="large"
                 data-logo_alignment="left">
            </div>
        </div>
    <?php else: ?>
        <p class="google-config-note">Per abilitare Google inserisci il Client ID in google_config.php.</p>
    <?php endif; ?>

    <p>Non hai un account? <a href="registrazione.php">Registrati</a></p>
</form>
</body>
</html>
