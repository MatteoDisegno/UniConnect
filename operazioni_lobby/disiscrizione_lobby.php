<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    if(!isset($_POST['id_lobby_scelta'])){
        header("Location: visualizza_lobby_partecipate.php");
        exit();
    }

    $id_lobby_scelta = $_POST["id_lobby_scelta"];
    $email_utente = $_SESSION['email_utente'];

    $sql = "
        DELETE FROM `partecipazioni`
        WHERE email=? AND id_lobby=?;
    ";

    $conn->execute_query($sql,[$email_utente,$id_lobby_scelta]);

    header("Location: visualizza_lobby_partecipate.php");
?>