<?php
session_start();
require_once 'db_config.php';
require_once 'google_config.php';

function google_auth_fail(string $reason = '1'): void
{
    header('Location: login.php?google_error=' . urlencode($reason));
    exit();
}

function redirect_after_login(array $utente): void
{
    $_SESSION['utente_id'] = $utente['id'];
    $_SESSION['nome_completo'] = $utente['nome_completo'];
    $_SESSION['ruolo'] = $utente['ruolo'];

    if ($utente['ruolo'] === 'admin') {
        header('Location: hr-gestionale.php');
    } else {
        header('Location: dashboard_dipendente.php');
    }
    exit();
}

function create_google_code(PDO $pdo, string $email): string
{
    $base = 'GOO' . strtoupper(substr(hash('sha256', $email), 0, 10));
    $code = $base;
    $count = 1;

    while (true) {
        $stmt = $pdo->prepare('SELECT id FROM utenti WHERE codice_identificativo = ?');
        $stmt->execute([$code]);

        if (!$stmt->fetch()) {
            return $code;
        }

        $count++;
        $code = substr($base . $count, 0, 30);
    }
}

function fetch_google_token_info(string $credential)
{
    $tokenInfoUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
    $response = @file_get_contents($tokenInfoUrl);

    if ($response !== false) {
        return $response;
    }

    if (!function_exists('curl_init')) {
        return false;
    }

    $ch = curl_init($tokenInfoUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    google_auth_fail();
}

if (!google_login_enabled()) {
    google_auth_fail('config');
}

$credential = $_POST['credential'] ?? '';
if ($credential === '' || strlen($credential) > 10000) {
    google_auth_fail();
}

$response = fetch_google_token_info($credential);

if ($response === false) {
    google_auth_fail();
}

$payload = json_decode($response, true);

if (
    !is_array($payload)
    || ($payload['aud'] ?? '') !== GOOGLE_CLIENT_ID
    || ($payload['email_verified'] ?? '') !== 'true'
    || empty($payload['email'])
) {
    google_auth_fail();
}

$email = $payload['email'];
$nome = $payload['name'] ?? $email;

try {
    $stmt = $pdo->prepare('SELECT * FROM utenti WHERE email = ?');
    $stmt->execute([$email]);
    $utente = $stmt->fetch();

    if ($utente) {
        redirect_after_login($utente);
    }

    $codice = create_google_code($pdo, $email);
    $passwordCasuale = password_hash(bin2hex(random_bytes(32)), PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO utenti (nome_completo, codice_identificativo, email, password, ruolo)
         VALUES (?, ?, ?, ?, 'dipendente')"
    );
    $stmt->execute([$nome, $codice, $email, $passwordCasuale]);

    $stmt = $pdo->prepare('SELECT * FROM utenti WHERE id = ?');
    $stmt->execute([$pdo->lastInsertId()]);
    $utente = $stmt->fetch();

    redirect_after_login($utente);
} catch (PDOException $e) {
    google_auth_fail();
}
?>
