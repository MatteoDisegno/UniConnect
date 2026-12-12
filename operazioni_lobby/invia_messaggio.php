<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    if(!isset($_POST['testo_messaggio']) || !isset($_SESSION['id_lobby_chat'])){
        header("Location: ../home.php");
        exit();
    }

    $email_utente = $_SESSION['email_utente'];
    $testo = $conn->real_escape_string($_POST['testo_messaggio']);
    $id_lobby = $_SESSION['id_lobby_chat'];

    //Controllo sel'utente è iscritto alla Lobby a cui vuole mandare il messaggio
    //e se la lobby è scaduta o no

    $iscritto = utente_iscritto_a_lobby($email_utente,$id_lobby,$conn);

    if(!$iscritto){
        header("Location: pagina_errore.php?err_msg_code=1");
        exit();
    }

    $scaduta = lobby_scaduta($id_lobby,$conn);

    if($scaduta){
        header("Location: pagina_errore.php?err_msg_code=7");
        exit();
    }

    $sql = "
        INSERT INTO `messaggio`(`testo`, `data_invio`, `ora_invio`, `email`, `id_lobby`) 
        VALUES (?,CURRENT_DATE,CURRENT_TIME,?,?);
    ";
    $conn->execute_query($sql,[$testo,$email_utente,$id_lobby]);

    header("Location: chat_lobby.php");

?>