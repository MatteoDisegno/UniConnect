<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    $email_utente = $_SESSION['email_utente'];
    $id_lobby_chat = $_POST['id_lobby_scelta'];
    
    //Controllo se l'utente partecipa alla lobby scelta
    $sql_controllo = "
        SELECT lobby.id_lobby,data,ora_fine
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE email='$email_utente' AND partecipazioni.id_lobby='$id_lobby_chat';
    ";

    $result=$conn->query($sql_controllo);
    if($result->num_rows<=0){
        header("Location: visualizza_lobby_partecipate.php?msg_err_code=100");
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

    //Query per collezionare tutti i messaggi della lobby
    $sql = "
        SELECT utente.email AS email,nome,cognome,eta,corso
        FROM partecipazioni JOIN utente ON partecipazioni.email=utente.email
        WHERE id_lobby = '$id_lobby_chat'
    ";

    $result = $conn->query($sql);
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
