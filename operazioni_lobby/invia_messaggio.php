<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    if(!isset($_POST['testo_messaggio']) || !isset($_SESSION['id_lobby_chat'])){
        header("Location: ../home.php");
        exit();
    }

    $email_utente = $_SESSION['email_utente'];
    $testo = $conn->real_escape_string($_POST['testo_messaggio']);
    $id_lobby = $_SESSION['id_lobby_chat'];

    //Controllo sel'utente è iscritto alla Lobby a cui vuole mandare il messaggio
    //e se la lobby è scaduta o no
    $sql_controllo = "
        SELECT lobby.id_lobby
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE email='$email_utente' AND (data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine>CURRENT_TIME));
    ";

    $result=$conn->query($sql_controllo);
    if($result->num_rows<=0){
        header("Location: pagina_errore.php?err_msg_code=1");
        exit();
    }

    $sql = "
        INSERT INTO `messaggio`(`testo`, `data_invio`, `ora_invio`, `email`, `id_lobby`) 
        VALUES ('$testo',CURRENT_DATE,CURRENT_TIME,'$email_utente','$id_lobby');
    ";

    $conn->query($sql);

    header("Location: chat_lobby.php");

?>