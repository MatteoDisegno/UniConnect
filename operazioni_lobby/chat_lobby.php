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

    //Destinazione del pulsante "Torna alle Lobby"
    if(!$scaduta){
        $link_indietro = "visualizza_lobby_partecipate.php";
    }else{
        $link_indietro = "visualizza_lobby_scadute.php";
    }

    function formattaOra($ora) {
    $o = new DateTime($ora);
    return $o->format("H:i");
    } 
            
    function formattaData($data) {
        $d = new DateTime($data);
        return $d->format("d/m/Y");
    }
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <title>Chat Lobby attiva</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous" /> 
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_chat.css" />
        <script>
            function set_scroll_bar(){
                var chatHistory = document.getElementById("chat");
                chatHistory.scrollTop = chatHistory.scrollHeight;
            }
        </script>
    </head>
    <body onload="set_scroll_bar();">
        <!-- Barra di navigazione -->
        <nav class="navbar navbar-expand-lg fixed-top app-navbar">
            <div class="container-fluid">

                <a class="navbar-brand m-0" href="../home.php">
                    <img src="../logo.png" alt="UniConnect" class="navbar-logo">
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipale" aria-controls="menuPrincipale" aria-expanded="false" aria-label="Apri il menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipale">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link-account text-decoration-none" href="../operazioni_account/visualizzazione_account.php">
                                <i class="bi bi-person-circle fs-5"></i>Account
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-logout text-decoration-none" href="../logout.php">
                                <i class="bi bi-box-arrow-right"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>

        <div class="container app-container pt-3 pb-4 pt-lg-4 pb-lg-5">
          <div class="chat-colonna">

            <!-- Intestazione pagina -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-1">Chat Lobby</h1>
                    <p class="text-muted mb-0">
                        <?php if(!$scaduta){ echo "Scrivi ai partecipanti della lobby"; } else { echo "Rileggi la chat della Lobby conclusa"; } ?>
                    </p>
                </div>
                <a href="<?php echo $link_indietro; ?>" class="btn-indietro text-decoration-none">
                    <i class="bi bi-arrow-left"></i>Torna alle Lobby
                </a>
            </div>

            <div class="card chat-card">

                <div class="chat-testata d-flex justify-content-between align-items-center gap-2">
                    <h2 class="fw-bold mb-0"><i class="bi bi-chat-dots-fill me-2"></i>Messaggi</h2>
                    <span class="badge rounded-pill badge-stato">
                        <?php if(!$scaduta){ echo "Lobby attiva"; } else { echo "Lobby archiviata"; } ?>
                    </span>
                </div>

                <div class="chat" id="chat">
                <?php
                    if($result->num_rows>0){
                        foreach($result as $row){
                            $email = $row['email'];

                            //Controllo se l'account è stato eliminato
                            if(is_null($email)){
                                $email = "";
                                $nome = "[Utente Eliminato]";
                                $cognome = "";
                            }else{
                                $nome = htmlspecialchars($row['nome']);
                                $cognome = htmlspecialchars($row['cognome']);
                            }
                            
                            $testo = str_replace("\\r\\n","<br>",htmlspecialchars($row['testo']));
                            $data_invio = htmlspecialchars($row['data_invio']);
                            $ora_invio = htmlspecialchars($row['ora_invio']);
                            $data_ora = formattaData($data_invio) . " | " . formattaOra($ora_invio);                                    

                            //Controllo se il messaggio è scritto dall'utente o da qualcun'altro
                            if($email == $_SESSION['email_utente']){
                            ?>
                                <div class="messaggio message_div_user">
                                    <div class="message_cont message_cont_user">
                                        <div class="messaggio-autore">Tu</div>
                                        <div><?php echo $testo; ?></div>
                                        <div class="messaggio-ora"><?php echo $data_ora; ?></div>
                                    </div>
                                </div>
                            <?php   }else{ ?>
                                <div class="messaggio message_div_friend">
                                    <div class="message_cont message_cont_friend">
                                        <div class="messaggio-autore"><?php echo "$nome $cognome"; ?> <small><?php echo htmlspecialchars($email); ?></small></div>
                                        <div><?php echo $testo; ?></div>
                                        <div class="messaggio-ora"><?php echo $data_ora; ?></div>
                                    </div>
                                </div>
                            <?php
                            }
                        }
                    //Caso in cui non sono presenti messaggi
                    }else{
                ?>
                    <div class="chat-vuota">
                        <div class="icon-circle mx-auto mb-3"><i class="bi bi-chat-square-text"></i></div>
                        <h3 class="h5 fw-semibold mb-0">
                            <?php if(!$scaduta){ echo "Nessuno ha ancora mandato un messaggio!"; } else { echo "Nessuno ha inviato messaggi in questa Lobby"; } ?>
                        </h3>
                    </div>
                <?php } ?>
                </div>

                <!-- Barra per scrivere messaggi (solo se la lobby non è scaduta) -->
                <div class="chat-footer">
                    <?php if(!$scaduta){ ?>
                        <form action="invia_messaggio.php" method="post" class="d-flex align-items-center gap-2">
                            <textarea class="form-control" name="testo_messaggio" rows="1" placeholder="Scrivi un messaggio..." required autofocus></textarea>
                            <button type="submit" class="btn-viola"><i class="bi bi-send-fill"></i>Invia</button>
                        </form>
                    <?php } else { ?>
                        <div class="chat-sola-lettura"><i class="bi bi-lock-fill"></i>Questa lobby è conclusa: non è più possibile inviare messaggi!</div>
                    <?php } ?>
                </div>

            </div>

          </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>