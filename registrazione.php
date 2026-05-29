<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione</title>
    <link rel="stylesheet" href="css_registrazione.css">
    <?php
        require_once 'google_config.php';
        if (google_login_enabled()):
    ?>
        <script src="https://accounts.google.com/gsi/client" async defer></script>
    <?php endif; ?>
</head>
<body>
    <form action="register_process.php" method="POST">
        <h2>Registrazione</h2>
        
        <label for="nome_completo">Nome Completo:</label>
        <input type="text" id="nome_completo" name="nome_completo" placeholder="Mario Rossi" required>

        <div class="split-fields">
            <div>
                <label for="data_nascita">Data di Nascita:</label>
                <input type="date" id="data_nascita" name="data_nascita" required>
            </div>
            <div>
                <label for="genere">Genere:</label>
                <select id="genere" name="genere">
                    <option value="M">Maschio</option>
                    <option value="F">Femmina</option>
                    <option value="altro">Altro / Non specificato</option>
                </select>
            </div>
        </div>

        <label for="codice_identificativo">Codice Identificativo (es. ID Aziendale):</label>
        <input type="text" id="codice_identificativo" name="codice_identificativo" required>
        
        <label for="telefono">Numero di Telefono:</label>
        <input type="tel" id="telefono" name="telefono" placeholder="+39 333 1234567">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="conferma_password">Conferma Password:</label>
        <input type="password" id="conferma_password" name="conferma_password" required>

        <div class="privacy-row">
            <input type="checkbox" id="privacy" name="privacy" required>
            <label for="privacy">Accetto i termini e l'informativa sulla privacy</label>
        </div>
        
        <div class="button-row">
            <input type="submit" value="Registrati">
            <input type="reset" value="Annulla">
        </div>

        <p class="login-note">
            Hai gia' un account? <a href="login.php">Accedi qui</a>
        </p>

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
                     data-text="signup_with"
                     data-size="large"
                     data-logo_alignment="left">
                </div>
            </div>
        <?php else: ?>
            <p class="google-config-note">Per abilitare la registrazione con Google inserisci il Client ID in google_config.php.</p>
        <?php endif; ?>
    </form>
</body>
</html>
