<html>
    <head>
        <title>Home Uniconnect</title>
    </head>
    <body>
        <h1>Home Uniconnect</h1>
        <?php
            session_start();
            include("check_login.inc");
            $nome = $_SESSION["nome_utente"];
            $cognome = $_SESSION["cognome_utente"];

            $msg = "
                <h2>Benvenuto ".$nome." ".$cognome."</h2>
            ";
        ?>
        <h3>Qui vanno i vari link</h3>
        <a href="operazioni_lobby/form_lobby.php">Crea una nuova Lobby</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_nuove.php">Iscriviti ad una Lobby</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_partecipate.php"> Viasualizza le Lobby a cui partecipi</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_scadute.php">Cronologia delle Lobby</a>
        <br>
        <a href="operazioni_account/visualizzazione_account.php">Visualizza dati Account</a>
        <br>
        <a href="recensione/visualizzazione_recensione.php">Recensioni</a>
        <br>
        <a href="logout.php">Logout</a>
    </body>
</html>