<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    $email_utente = $_SESSION['email_utente'];
    $id_lobby_chat = $_POST['id_lobby_scelta'];

    //Controllo se l'utente partecipa alla lobby scelta
    $iscritto = utente_iscritto_a_lobby($email_utente,$id_lobby_chat,$conn);

    if(!$iscritto){
        header("Location: pagina_errore.php?err_msg_code=1");
        exit();
    }

    //Controllo per stabilire se la lobby è scaduta
    $scaduta = lobby_scaduta($id_lobby_chat,$conn);
    
    
    /* $sql_controllo = "
        SELECT lobby.id_lobby,data,ora_fine
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE email=? AND partecipazioni.id_lobby=?;
    ";

    $result=$conn->execute_query($sql_controllo,[$email_utente,$id_lobby_chat]);
    if($result->num_rows<=0){
        header("Location: pagina_errore.php?err_msg_code=2");
        exit();
    }

    //Controllo per stabilire se la lobby è scaduta
    $row = mysqli_fetch_array($result);
    $data_lobby = strtotime($row['data']);
    $ora_fine = strtotime($row['ora_fine']);

    date_default_timezone_set("Europe/Rome");
    $data_corrente = strtotime(date('Y-m-d'));
    $ora_corrente = time();

    $differenza_data = $data_lobby - $data_corrente;
    $differenza_data_giorni = $differenza_data / (60*60*24);
    $differenza_ora = $ora_fine - $ora_corrente;

    if($differenza_data_giorni<0){
        $scaduta = true;
    }else if($differenza_data_giorni == 0 && $differenza_ora<0){
        $scaduta = true;
    }else{
        $scaduta = false;
    }
    */

    //Query per collezionare tutti i partecipanti della lobby
    $sql = "
        SELECT utente.email AS email,nome,cognome,eta,corso
        FROM partecipazioni JOIN utente ON partecipazioni.email=utente.email
        WHERE id_lobby = ?
    ";

    $result = $conn->execute_query($sql,[$id_lobby_chat]);
?>
<html>
    <head>
        <title>Partecipanti Lobby</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <h1>Partecipanti della Lobby</h1>
        <div class='container'>
            <?php
                
                $messaggio_html = "";

                foreach($result as $row){

                    $email = $row['email'];
                    $nome = $row['nome'];
                    $cognome = $row['cognome'];
                    $eta = $row['eta'];
                    $corso = $row['corso'];

                    $messaggio_html = "
                        <div class='container' width=100%>
                            <h5>$nome $cognome $email</h5>
                            <p>$eta anni | $corso</p>
                        </div>
                    ";
                    
                    echo $messaggio_html;
                }

            ?>
        </div>

        <?php

            if(!$scaduta){
                echo "<a href='visualizza_lobby_partecipate.php'>Torna indietro</a>";
            }else{
                echo "<a href='visualizza_lobby_scadute.php'>Torna indietro</a>";
            }          
        ?>
    </body>
</html>
