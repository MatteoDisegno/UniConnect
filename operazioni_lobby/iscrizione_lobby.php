<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    $email_utente = $_SESSION['email_utente'];

    $num_lobby_attive = num_lobby_attive_utente($email_utente, $conn);
    if($num_lobby_attive >= 3){
        $_SESSION["err_msg"] = "Puoi partecipare al massimo a 3 Lobby contemporaneamente!";
        header("Location: ../home.php");
        exit();
    }

    $num_questionari = num_questionari_utente($email_utente, $conn);
    if($num_questionari > 0){
        $_SESSION["err_msg"] = "Per partecipare ad altre Lobby devi compilare tutti i questionari di gradimento delle Lobby archiviate!";
        header("Location: ../home.php?");
        exit();
    }

    if(!isset($_POST['id_lobby_scelta'])){
        header("Location: visualizza_lobby_nuove.php");
        exit();
    }

    /*
    Bisogna rifare tutti i controlli se la lobby selezionata è idonea
    */

    $id_lobby_scelta = $_POST["id_lobby_scelta"];

    $sql = "SELECT * FROM lobby WHERE id_lobby=?";
    $result = $conn->execute_query($sql,[$id_lobby_scelta]);
    $row = $result -> fetch_assoc();
    $data = $row['data'];
    $fine = $row['ora_fine'];
    $inizio = $row['ora_inizio'];
    $controllo_data = controllo_data($email_utente,$data,$fine,$inizio,$conn);

    if($controllo_data>0){
        $_SESSION["err_msg"] = "Stai già partecipando ad una Lobby in questa data nella stessa fascia oraria!";
        header("Location: ../home.php?");
        exit();
    }
  

    $sql = "
        INSERT INTO `partecipazioni`(`email`, `id_lobby`)
        VALUES (?,?);
    ";

    $conn->execute_query($sql,[$email_utente,$id_lobby_scelta]);

    header("Location: visualizza_lobby_nuove.php");
?>