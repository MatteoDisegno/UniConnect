<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    $email_utente = $_SESSION['email_utente'];

    $num_lobby_attive = num_lobby_attive_utente($email_utente, $conn);
    if($num_lobby_attive >= 3){
        header("Location: ../home.php");
        exit();
    }

    $num_questionari = num_questionari_utente($email_utente, $conn);
    if($num_questionari > 0){
        header("Location: visualizza_lobby_scadute.php");
        exit();
    }

    $titolo = $conn->real_escape_string($_POST['titolo']);
    $descrizione = $conn->real_escape_string($_POST['descrizione']);
    $capienza = $conn->real_escape_string($_POST['capienza']);
    $categoria = $conn->real_escape_string($_POST['categoria']);
    $luogo = $conn->real_escape_string($_POST['luogo']);
    $data = $conn->real_escape_string($_POST['data']);
    $data_programmata = strtotime($data);
    $ora_inizio = $conn->real_escape_string($_POST['ora_inizio']);
    $ora_fine = $conn->real_escape_string($_POST['ora_fine']);

    //Controlli sulla capienza (sebbene ci sono gli stessi limiti nel form_lobby.php)
    if($capienza<3){
        header("Location: form_lobby.php?err_msg_code=1");
        exit();
    }
    if($capienza>25){
        header("Location: form_lobby.php?err_msg_code=2");
        exit();
    }

    //Controllo lobby (stesso orario e data)
    $controllo_data = controllo_data($email_utente, $data, $ora_fine, $ora_inizio, $conn);
    if($controllo_data>0){
        header("Location: form_lobby.php?err_msg_code=8");
        exit();
    }

    //Controlli sulla data
    date_default_timezone_set("Europe/Rome");
    $data_corrente = strtotime(date("Y-m-d"));

    $differenza_data = $data_programmata - $data_corrente;
    $diff_in_giorni = round($differenza_data / (60 * 60 * 24));

    if($diff_in_giorni<0){
        header("Location: form_lobby.php?err_msg_code=3");
        exit();
    }
    if($diff_in_giorni>7){
        header("Location: form_lobby.php?err_msg_code=4");
        exit();
    }

    //Controlli sull'orario
    $ora_fine_num = strtotime($ora_fine);
    $ora_inizio_num = strtotime($ora_inizio);

    if($diff_in_giorni==0){
        $ora_corrente = time();

        $differenza_orario_corrente = $ora_inizio_num-$ora_corrente;
        $diff_corrente_minuti = $differenza_orario_corrente / 60;
        
        if($diff_corrente_minuti<0){
            header("Location: form_lobby.php?err_msg_code=5");
            exit();
        }
    }

    $differenza_orario = $ora_fine_num-$ora_inizio_num;
    $diff_orario_minuti = $differenza_orario / 60;

    if($diff_orario_minuti<0){
        header("Location: form_lobby.php?err_msg_code=6");
        exit();
    }

    if($diff_orario_minuti<10){
        header("Location: form_lobby.php?err_msg_code=7");
        exit();
    }

    //Inizialmente le prime due query erano unite e non funzionava
    //poi le ho separate e improvvisamente funziona???
    //Le volevo eseguire in modo congiunto per assicurarmi che "LAST_INSERT_ID()" prendesse precissamente l'ID dell'ultimo insert
    //invece di per esempio prenderlo da un altro insert nel caso stesse accadendo contemporaneamente ma bohhhh non lo so.
    $sql = "
        INSERT INTO `lobby`(`titolo`, `descrizione`, `categoria`, `capienza`, `luogo`, `data`, `ora_inizio`, `ora_fine`) 
        VALUES (?,?,?,?,?,?,?,?);
    ";
    $conn->execute_query($sql,[$titolo,$descrizione,$categoria,$capienza,$luogo,$data,$ora_inizio,$ora_fine]);

    $sql = "SELECT LAST_INSERT_ID()";
    $result = $conn->query($sql);

    $row = mysqli_fetch_array($result);
    $nuovo_id_lobby = $row['LAST_INSERT_ID()'];
    $sql = "
        INSERT INTO `partecipazioni`(`email`, `id_lobby`) 
        VALUES (?,?);
    ";
    $conn->execute_query($sql,[$email_utente,$nuovo_id_lobby]);

    header("Location: ../home.php");
?>