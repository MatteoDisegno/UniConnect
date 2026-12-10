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
        <a href="operazioni_account/visualizzazione_account.php">Visualizzazione Account</a>
        <a href="logout.php">Logout</a>
    </body>
</html>