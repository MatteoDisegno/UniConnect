<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    $email = $_SESSION['email_utente'];

    $sql = "
        SELECT id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine
        FROM lobby 
        WHERE 
        id_lobby NOT IN (
            SELECT lobby.id_lobby
            FROM lobby LEFT JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE email=?)
        AND (data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_inizio>CURRENT_TIME))
    ";

    $vettore_parametri = [$email];
    $filtri_attivi = false;

    if(isset($_POST['categoria_filtro'])){
        $sql = $sql . " AND categoria = ?";
        array_push($vettore_parametri,$_POST['categoria_filtro']);
        $filtri_attivi = true;
    }

    if(isset($_POST['data_filtro']) && $_POST['data_filtro']!=""){
        $sql = $sql . " AND data = ?";
        array_push($vettore_parametri,$_POST['data_filtro']);
        $filtri_attivi = true;
    }    

    if(isset($_POST['testo_filtro'])){
        $parole_chiave = explode(" ",$conn->real_escape_string($_POST['testo_filtro']));
        foreach($parole_chiave as $parola){
            $parola_modificata = "%" . $parola . "%";
            $sql = $sql . " AND (titolo LIKE ? OR descrizione LIKE ?)";
            array_push($vettore_parametri,$parola_modificata);
            array_push($vettore_parametri,$parola_modificata);
        }      
        $filtri_attivi = true;
    }   

    $result = $conn->execute_query($sql,$vettore_parametri);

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
        <title>Lobby nuove</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_lobby_nuove.css">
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
                    <h1 class="h2 fw-bold mb-1">Lobby nuove in programma!</h1>
                    <p class="text-muted mb-0">Trova una lobby a cui unirti ed iscriviti</p>
                </div>
                <a href="../home.php" class="btn-indietro text-decoration-none">
                    <i class="bi bi-arrow-left"></i>Torna alla Home
                </a>
            </div>
            
            <!-- Filtri di ricerca -->
            <div class="card filtri-card mb-4">
                <form action="visualizza_lobby_nuove.php" method="post" class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="testo" class="form-label"><i class="bi bi-search"></i>Parole chiave</label>
                        <input type="text" class="form-control" id="testo" name="testo_filtro" placeholder="Cerca per titolo o descrizione">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="categoria" class="form-label"><i class="bi bi-tag-fill"></i>Tipo</label>
                        <select class="form-select" id="categoria" name="categoria_filtro">
                            <option value="" disabled selected>-- Seleziona --</option>
                            <option value="gruppo di lavoro">Gruppo di lavoro</option>
                            <option value="svago">Svago</option>
                            <option value="pranzo">Pranzo</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="data" class="form-label"><i class="bi bi-calendar-event-fill"></i>Data</label>
                        <input type="date" class="form-control" id="data" name="data_filtro">
                    </div>
                    <div class="col-12 col-md-2 d-grid">
                        <button type="submit" class="btn-viola justify-content-center"><i class="bi bi-funnel-fill"></i>Filtra</button>
                    </div>
                </form>
            </div>
        <?php if($result->num_rows>0){ ?>
            <div class="row g-4">
            <?php
                foreach($result as $row){

                    $flag_categoria = true;
                    $flag_data = true;

                    $id_lobby = htmlspecialchars($row['id_lobby']);
                    $titolo = htmlspecialchars($row['titolo']);
                    $descrizione = htmlspecialchars($row['descrizione']);
                    $categoria = htmlspecialchars($row['categoria']);
                    $capienza = htmlspecialchars($row['capienza']);
                    $luogo = htmlspecialchars($row['luogo']);
                    $data = htmlspecialchars($row['data']);
                    $ora_inizio = htmlspecialchars($row['ora_inizio']);
                    $ora_fine = htmlspecialchars($row['ora_fine']);
                    $num_partecipanti = num_iscritti_lobby($id_lobby,$conn);
                    $lobby_piena = ($num_partecipanti>=$capienza);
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
                            <li<?php if($lobby_piena){ echo ' class="piena"'; } ?>>
                                <i class="bi bi-people-fill"></i>Partecipanti: <?php echo $num_partecipanti; ?>/<?php echo $capienza; ?> </li>
                            <li><i class="bi bi-geo-alt-fill"></i><?php echo $luogo; ?></li>
                            <li><i class="bi bi-calendar-event-fill"></i><?php echo formattaData($data); ?></li>
                            <li><i class="bi bi-clock-fill"></i>Dalle <?php echo formattaOra($ora_inizio); ?> alle <?php echo formattaOra($ora_fine); ?></li>
                        </ul>
                    </div>

                    <!-- Azioni -->
                    <div class="card-footer bg-white border-0 d-flex justify-content-center align-items-center flex-wrap gap-3 pb-3 px-4">
                        <form action="iscrizione_lobby.php" method="post" class="m-0">
                            <input type="hidden" name="id_lobby_scelta" value="<?php echo $id_lobby; ?>">
                            <button type="submit" class="btn-viola" <?php if($lobby_piena){ echo "disabled"; } ?>><i class="bi bi-person-plus-fill"></i>Iscriviti</button>
                        </form>
                        <?php if($lobby_piena){ ?>
                            <span class="badge rounded-pill badge-completa"><i class="bi-person-fill-lock me-1"></i>Lobby al completo!</span>
                        <?php } ?>
                    </div>

                </div>
            </div>
            <?php } ?>

            </div>
            <?php } else if($filtri_attivi) { ?>
                <div class="card lobby-card text-center p-5">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-search"></i></div>
                    <h3 class="h5 fw-semibold mb-1">Non c'è nessuna lobby con i filtri applicati!</h3>
                    <p class="text-muted mb-0">Prova a cambiare o a svuotare i filtri di ricerca.</p>
                </div>
            <?php } else { ?>
                <div class="card lobby-card text-center p-5">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-calendar-plus"></i></div>
                    <h3 class="h5 fw-semibold mb-1">Non c'è nessuna lobby a cui partecipare</h3>
                    <p class="text-muted mb-0">Creane una tu!</p>
                </div>
            <?php } ?>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>