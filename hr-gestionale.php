<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['utente_id']) || $_SESSION['ruolo'] != 'admin') {
    header("Location: login.php");
    exit();
}

$dipendenti = $pdo->query("SELECT * FROM utenti WHERE ruolo = 'dipendente'");
$ferie = $pdo->query("SELECT ferie.*, utenti.nome_completo
                      FROM ferie, utenti
                      WHERE ferie.id_utente = utenti.id
                      ORDER BY ferie.data_inizio DESC");

$presenze = $pdo->query("SELECT presenze.*, utenti.nome_completo
                         FROM presenze, utenti
                         WHERE presenze.id_utente = utenti.id
                         ORDER BY presenze.data DESC");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestionale HR</title>
    <link rel="stylesheet" href="hr-gestionale.css">
</head>
<body>

<header>
    <h1>Gestionale HR</h1>
    <p>Benvenuto <?php echo $_SESSION['nome_completo']; ?></p>

    <a href="hr-gestionale.php">Home</a>
    <a href="lista_dipendenti.php">Lista dipendenti</a>
    <a href="logout.php">Esci</a>
</header>

<main>

    <section class="box">
        <h2>Dipendenti</h2>

        <table>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Codice</th>
            </tr>

            <?php foreach ($dipendenti as $d) { ?>
                <tr>
                    <td><?php echo $d['nome_completo']; ?></td>
                    <td><?php echo $d['email']; ?></td>
                    <td><?php echo $d['codice_identificativo']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </section>

    <section class="box">
        <h2>Richieste ferie</h2>

        <table>
            <tr>
                <th>Dipendente</th>
                <th>Tipo</th>
                <th>Da</th>
                <th>A</th>
                <th>Stato</th>
                <th>Azioni</th>
            </tr>

            <?php foreach ($ferie as $f) { ?>
                <tr>
                    <td><?php echo $f['nome_completo']; ?></td>
                    <td><?php echo $f['tipo_richiesta']; ?></td>
                    <td><?php echo $f['data_inizio']; ?></td>
                    <td><?php echo $f['data_fine']; ?></td>
                    <td><?php echo $f['stato']; ?></td>
                    <td>
                        <?php if ($f['stato'] == 'In attesa') { ?>
                            <a class="ok" href="gestisci_ferie.php?id=<?php echo $f['id']; ?>&azione=approva">Approva</a>
                            <a class="no" href="gestisci_ferie.php?id=<?php echo $f['id']; ?>&azione=rifiuta">Rifiuta</a>
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </section>

    <section class="box">
        <h2>Registro entrate e uscite</h2>

        <table>
            <tr>
                <th>Dipendente</th>
                <th>Data</th>
                <th>Entrata</th>
                <th>Uscita</th>
                <th>Stato</th>
            </tr>

            <?php foreach ($presenze as $p) { ?>
                <tr>
                    <td><?php echo $p['nome_completo']; ?></td>
                    <td><?php echo $p['data']; ?></td>
                    <td><?php echo $p['ora_entrata']; ?></td>
                    <td><?php echo $p['ora_uscita']; ?></td>
                    <td><?php echo $p['stato']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </section>

</main>

</body>
</html>