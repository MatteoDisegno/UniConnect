<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    /*
        DESCRIZIONE QUERY

        [1]
            SELECT id_lobby FROM `lobby` 
            WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME)

            Seleziona le Lobby non ancora scadute
            Non mostra le lobby programmate per oggi se sono già iniziate.

        [2]

            SELECT id_lobby FROM partecipazioni
            WHERE email='$email'

            Lobby in cui l'utente corrente partecipa

        [3]
            SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
            FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE lobby.id_lobby IN (
                    [1]
                    )
                AND lobby.id_lobby NOT IN (
                    [2]
                    )
            GROUP BY id_lobby;

            Estrai le informazione delle lobby valide a cui partecipa l'utente
            e conta quante persone partecipano alle stesse.

    */
    $email = $_SESSION['email_utente'];

    $sql = "
        SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE lobby.id_lobby IN (
                SELECT id_lobby FROM `lobby` 
                WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine>CURRENT_TIME)
                )
            AND lobby.id_lobby IN (
                SELECT id_lobby FROM partecipazioni
                WHERE email=?
                )
        GROUP BY id_lobby;
    ";

    $result = $conn->execute_query($sql,[$email]);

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
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lobby partecipate</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_lobby_partecipate.css">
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

        <div class="container app-container py-4 py-lg-5">

            <!-- Intestazione pagina -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-1">Le tue Lobby attive</h1>
                    <p class="text-muted mb-0">Le attività in programma a cui sei attualmente iscritto</p>
                </div>
                <a href="../home.php" class="btn-indietro text-decoration-none">
                    <i class="bi bi-arrow-left"></i>Torna alla Home
                </a>
            </div>

        <?php if($result->num_rows>0){ ?>
            <div class="row g-4">
                <?php
                    foreach($result as $row){
                        $id_lobby = htmlspecialchars($row['id_lobby']);
                        $titolo = htmlspecialchars($row['titolo']);
                        $descrizione = htmlspecialchars($row['descrizione']);
                        $categoria = htmlspecialchars($row['categoria']);
                        $capienza = htmlspecialchars($row['capienza']);
                        $luogo = htmlspecialchars($row['luogo']);
                        $data = htmlspecialchars($row['data']);
                        $ora_inizio = htmlspecialchars($row['ora_inizio']);
                        $ora_fine = htmlspecialchars($row['ora_fine']);
                        $num_partecipanti = $row['COUNT(*)'];
                ?>
                <div class="col-12 col-lg-6">
                        <div class="card lobby-card h-100">
                            <div class="lobby-testata d-flex justify-content-between align-items-center gap-2">
                                <h2 class="h5 fw-bold mb-0"><?php echo $titolo; ?></h2>
                                <span class="badge rounded-pill badge-categoria"><?php echo $categoria; ?></span>
                            </div>

                            <div class="card-body">
                                <p class="mb-3"><?php echo $descrizione; ?></p>
                                <ul class="lobby-info">
                                    <li><i class="bi bi-people-fill"></i>Partecipanti: <?php echo $num_partecipanti; ?>/<?php echo $capienza; ?></li>
                                    <li><i class="bi bi-geo-alt-fill"></i><?php echo $luogo; ?></li>
                                    <li><i class="bi bi-calendar-event-fill"></i><?php echo formattaData($data); ?></li>
                                    <li><i class="bi bi-clock-fill"></i>Dalle <?php echo formattaOra($ora_inizio); ?> alle <?php echo formattaOra($ora_fine); ?></li>
                                </ul>
                            </div>

                            <!-- Azioni -->
                            <div class="card-footer bg-white border-0 d-flex justify-content-center flex-wrap gap-2 pb-3 px-4">
                                <form action="mostra_partecipanti.php" method="post" class="m-0">
                                    <input type="hidden" name="id_lobby_scelta" value="<?php echo $id_lobby; ?>">
                                    <button type="submit" class="btn-outline-viola"><i class="bi bi-people me-1"></i>Mostra partecipanti</button>
                                </form>
                                <form action="chat_lobby.php" method="post" class="m-0">
                                    <input type="hidden" name="id_lobby_scelta" value="<?php echo $id_lobby; ?>">
                                    <button type="submit" class="btn-outline-viola"><i class="bi bi-chat-dots me-1"></i>Chat Lobby attiva</button>
                                </form>
                                <form action="disiscrizione_lobby.php" method="post" class="m-0">
                                    <input type="hidden" name="id_lobby_scelta" value="<?php echo $id_lobby; ?>">
                                    <button type="submit" class="btn-outline-rosso"><i class="bi bi-x-circle me-1"></i>Cancella iscrizione</button>
                                </form>
                            </div>

                        </div>
                    </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="card lobby-card text-center p-5">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-calendar-x"></i></div>
                    <h3 class="h5 fw-semibold mb-1">Non stai partecipando a nessuna Lobby al momento</h3>
                    <p class="text-muted mb-0">Esplora le Lobby disponibili per unirti ad un nuovo gruppo.</p>
                </div>
            <?php } ?>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>