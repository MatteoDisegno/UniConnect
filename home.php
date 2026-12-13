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
        <a href="logout.php">Logout</a>
        <a href="logout.php">Logout</a>
        <br>
        <a href="operazioni_lobby/form_lobby.php">Form Lobby</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_nuove.php">Nuove Lobby</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_partecipate.php">Lobby partecipate</a>
        <br>
        <a href="operazioni_lobby/visualizza_lobby_scadute.php">Cronologia Lobby</a>
    </body>
</html>