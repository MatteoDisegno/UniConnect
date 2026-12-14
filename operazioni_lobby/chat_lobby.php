<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    if(isset($_POST['id_lobby_scelta'])){
        $_SESSION['id_lobby_chat'] = $_POST['id_lobby_scelta'];
    }
    if(!isset($_SESSION['id_lobby_chat'])){
        header("Location: visualizza_lobby_partecipate.php");
        exit();
    }
    $email_utente = $_SESSION['email_utente'];
    $id_lobby_chat = $_SESSION['id_lobby_chat'];
    
    $iscritto = utente_iscritto_a_lobby($email_utente,$id_lobby_chat,$conn);

    if(!$iscritto){
        header("Location: pagina_errore.php?err_msg_code=3");
        exit();
    }

    $scaduta = lobby_scaduta($id_lobby_chat,$conn);

    //Query per collezionare tutti i messaggi della lobby
    $sql = "
        SELECT testo,data_invio,ora_invio,nome,cognome,utente.email
        FROM messaggio LEFT JOIN utente ON messaggio.email=utente.email
        WHERE id_lobby = ?
        ORDER BY data_invio ASC, ora_invio ASC;
    ";

    //echo $sql;

    $result = $conn->execute_query($sql,[$id_lobby_chat]);
?>
<html>
    <head>
        <title>Chat Lobby attiva</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous" /> 
        <link rel="stylesheet" href="stile_chat.css" />
        <script>
            function set_scroll_bar(){
                var chatHistory = document.getElementById("chat");
                chatHistory.scrollTop = chatHistory.scrollHeight;
            }
        </script>
    </head>
    <body onload="set_scroll_bar();">
        <h1>Chat Lobby</h1>
        <div class='container chat' id='chat'>
        <?php
            
            $messaggio_html = "";

            if($result->num_rows>0){
                foreach($result as $row){
                    $email = $row['email'];

                    //Controllo se l'account è stato eliminato
                    if(is_null($email)){
                        $email = "";
                        $nome = "[ Utente Eliminato ]";
                        $cognome = "";
                    }else{
                        $nome = $row['nome'];
                        $cognome = $row['cognome'];
                    }
                    
                    $testo = str_replace("\\r\\n","<br>",($row['testo']));
                    $data_invio = $row['data_invio'];
                    $ora_invio = $row['ora_invio'];                                    

                    //Controllo se il messaggio è scritto dall'utente o da qualcun'altro
                    if($email == $_SESSION['email_utente']){
                        $messaggio_html = "
                            <div align='right' class='container message_div_user'>
                                <h5>$nome $cognome</h5>
                                <h5 class='message_cont message_cont_user'>$testo</h5>
                                <p>$data_invio | $ora_invio</p>
                            </div>
                        ";
                    }else{
                        $messaggio_html = "
                            <div align='left' class='container message_div_friend'>
                                <h5>$nome $cognome $email</h5>
                                <h5 class='message_cont message_cont_friend'>$testo</h5>
                                <p>$data_invio | $ora_invio</p>
                            </div>
                        ";
                    }        
                    
                    echo $messaggio_html;
                }
            //Caso in cui non sono presenti messaggi
            }else{
                if(!$scaduta){
                    echo "<h3>Nessuno ha ancora mandato un messaggio... sii il primo!</h3>";
                }else{
                    echo "<h3>Nessuno ha inviato messaggi in questa Lobby</h3>";
                }
               
            }
        ?>
        </div>      
        <br>
        <div class='container' width='100%' align='center'>
        <?php
            //Aggiunta della barra per scrivere messaggi se la lobby non è scaduta
            if(!$scaduta){
                echo "
                    <form action='invia_messaggio.php' method='post'>
                        <textarea name='testo_messaggio' rows='2' cols='100%' required autofocus></textarea>
                        <input class='btn btn-primary' type='submit' value='Invia'>
                    </form>
                ";
            }

            if(!$scaduta){
                echo "<a class='btn btn-danger' href='visualizza_lobby_partecipate.php'>Torna indietro</a>";
            }else{
                echo "<a class='btn btn-danger' href='visualizza_lobby_scadute.php'>Torna indietro</a>";
            }    
        ?>
        </div>
    </body>
</html>