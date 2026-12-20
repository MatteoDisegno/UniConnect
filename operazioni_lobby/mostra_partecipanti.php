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

    //Destinazione del pulsante "Torna alle Lobby"
    if(!$scaduta){
        $link_ritorno = "visualizza_lobby_partecipate.php";
    }else{
        $link_ritorno = "visualizza_lobby_scadute.php";
    }
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <title>Partecipanti Lobby</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_mostra_partecipanti.css">
    </head>
    <body>
        <!-- Barra di navigazione (uguale alla home) -->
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

        <header class="header-sezione">
            <div class="container app-container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-center text-md-start">
                    <div>
                        <h1 class="titolo-pagina mb-1">Partecipanti della Lobby</h1>
                        <p class="sottotitolo-pagina mb-0">
                            <?php echo $result->num_rows; ?> <?php echo ($result->num_rows == 1) ? 'studente iscritto' : 'studenti iscritti'; ?>
                        </p>
                    </div>
                    <a href="<?php echo $link_ritorno; ?>" class="btn-indietro text-decoration-none">
                        <i class="bi bi-arrow-left"></i>Torna alle Lobby
                    </a>
                </div>
            </div>
        </header>

        <!-- Lista partecipanti -->
        <main class="container app-container py-4">
            <div class="row g-3">
                <?php
                    foreach($result as $row){
                        $email = htmlspecialchars($row['email']);
                        $nome = htmlspecialchars($row['nome']);
                        $cognome = htmlspecialchars($row['cognome']);
                        $eta = htmlspecialchars($row['eta']);
                        $corso = htmlspecialchars($row['corso']);

                        // Iniziali per l'avatar circolare
                        $iniziali = strtoupper(substr($row['nome'], 0, 1) . substr($row['cognome'], 0, 1));
                        $is_you = ($row['email'] === $email_utente);

                        echo "
                        <div class='col-12 col-md-6'>
                            <div class='card card-partecipante h-100'>
                                <div class='card-body d-flex align-items-center gap-3'>
                                    <div class='avatar-studente'>$iniziali</div>
                                    <div class='flex-grow-1 min-w-0'>
                                        <div class='d-flex align-items-center flex-wrap gap-2 mb-1'>
                                            <h5 class='nome-studente mb-0'>$nome $cognome</h5>" .
                                            ($is_you ? "<span class='badge rounded-pill badge-tu'>Tu</span>" : "") . "
                                        </div>
                                        <div class='email-studente text-truncate mb-2'>
                                            <i class='bi bi-envelope me-1'></i>$email
                                        </div>
                                        <div class='d-flex flex-wrap gap-2'>
                                            <span class='badge rounded-pill badge-info-studente'>
                                                <i class='bi bi-mortarboard-fill me-1'></i>$corso
                                            </span>
                                            <span class='badge rounded-pill badge-info-studente'>
                                                <i class='bi bi-calendar3 me-1'></i>$eta anni
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ";
                    }
                ?>
            </div>
        </main>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
