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
        <a href="operazioni_account/form_modifica_account.php">Modifica Account</a>
        <a href="operazioni_account/avviso_elimina_account.php">Elimina Account</a>
        <a href="logout.php">Logout</a>
    </body>
</html>