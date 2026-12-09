<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    if(!isset($_POST['testo_messaggio']) || !isset($_SESSION['id_lobby_chat'])){
        header("Location: ../home.php");
        exit();
    }

    $email_utente = $_SESSION['email_utente'];
    $testo = $_POST['testo_messaggio'];
    $id_lobby = $_SESSION['id_lobby_chat'];

    $sql = "
        INSERT INTO `messaggio`(`testo`, `data_invio`, `ora_invio`, `email`, `id_lobby`) 
        VALUES ('$testo',CURRENT_DATE,CURRENT_TIME,'$email_utente','$id_lobby');
    ";

    $conn->query($sql);

    header("Location: chat_lobby_attiva.php");

?>