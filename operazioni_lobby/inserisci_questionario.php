<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    if(!isset($_POST['valutazione']) || !isset($_POST['id_lobby_scelta'])){
        header("Location: ../home.php");
        exit();
    }

    $email_utente = $_SESSION['email_utente'];
    $id_lobby = $_POST['id_lobby_scelta'];
    $valutazione = $_POST['valutazione'];

    //Controllo sel'utente è iscritto alla Lobby e se la Lobby è scaduta
    $sql_controllo = "
        SELECT lobby.id_lobby
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE email='$email_utente' AND partecipazioni.id_lobby='$id_lobby' AND (data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME));
    ";

    $result=$conn->query($sql_controllo);
    if($result->num_rows<=0){
        header("Location: pagina_errore.php?err_msg_code=4");
        exit();
    }

    //Controllo se la Lobby è già stata valutata
    $sql_controllo = "
        SELECT id_questionario
        FROM questionario
        WHERE email=? AND id_lobby=?;
    ";

    $result=$conn->execute_query($sql_controllo,[$email_utente,$id_lobby]);
    if($result->num_rows>0){
        header("Location: pagina_errore.php?err_msg_code=6");
        exit();
    }

    //Controllo sul valore della recensione
    if($valutazione > 5 || $valutazione < 1){
        header("Location: pagina_errore.php?err_msg_code=5");
        exit();
    }

    $sql = "
        INSERT INTO `questionario`(`valutazione`, `id_lobby`, `email`) 
        VALUES (?,?,?)
    ";

    $conn->execute_query($sql,[$valutazione,$id_lobby,$email_utente]);

    header("Location: visualizza_lobby_scadute.php");

?>