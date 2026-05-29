<?php
/*
    Inserisci qui il Client ID creato su Google Cloud Console.
    Esempio: 1234567890-abcdefg.apps.googleusercontent.com
*/

const GOOGLE_CLIENT_ID = 'INSERISCI_IL_TUO_CLIENT_ID_GOOGLE.apps.googleusercontent.com';

function google_login_enabled(): bool
{
    return GOOGLE_CLIENT_ID !== ''
        && strpos(GOOGLE_CLIENT_ID, 'INSERISCI_IL_TUO_CLIENT_ID_GOOGLE') === false;
}
?>
