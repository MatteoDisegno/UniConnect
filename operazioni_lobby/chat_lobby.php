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
            include("../check_login.inc");
            include("../connessione_db.inc");

            if(isset($_POST['id_lobby_scelta'])){
                $_SESSION['id_lobby_chat'] = $_POST['id_lobby_scelta'];
            }
            if(!isset($_SESSION['id_lobby_chat'])){
                header("Location: visualizza_lobby_partecipate.php");
                exit();
            }
            $email_utente = $_SESSION['email_utente'];
            $id_lobby_chat = $_SESSION['id_lobby_chat'];
            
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
                SELECT testo,data_invio,ora_invio,nome,cognome,utente.email
                FROM messaggio LEFT JOIN utente ON messaggio.email=utente.email
                WHERE id_lobby = '$id_lobby_chat'
                ORDER BY data_invio ASC, ora_invio ASC;
            ";

            //echo $sql;

            $result = $conn->query($sql);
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
                    
                    $testo = $row['testo'];
                    $data_invio = $row['data_invio'];
                    $ora_invio = $row['ora_invio'];                                    

                    //Controllo se il messaggio è scritto dall'utente o da qualcun'altro
                    if($email == $_SESSION['email_utente']){
                        $messaggio_html = "
                            <div align='right' class='container message_div_user'>
                                <h5>$nome $cognome</h5>
                                <h5 class='message_cont_user'>$testo</h5>
                                <p>$data_invio | $ora_invio</p>
                            </div>
                        ";
                    }else{
                        $messaggio_html = "
                            <div align='left' class='container message_div_friend'>
                                <h5>$nome $cognome $email</h5>
                                <h5 class='message_cont_friend'>$testo</h5>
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

            //Aggiunta della barra per scrivere messaggi se la lobby non è scaduta
            if(!$scaduta){
                echo "<div class='container' style='width=100%'>
                    <form action='invia_messaggio.php' method='post'>
                        <input type='text' name='testo_messaggio' required autofocus>
                        <input type='submit' value='Invia'>
                    </form>
                </div>";
            }

        ?>
        </div>      
        <br>
        <?php
            if(!$scaduta){
                echo "<a href='visualizza_lobby_partecipate.php'>Torna indietro</a>";
            }else{
                echo "<a href='visualizza_lobby_scadute.php'>Torna indietro</a>";
            }          
        ?>
    </body>
</html>