<!DOCTYPE html>
<html lang='it'>
    <head>
        <title>Home Uniconnect</title>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
            <link rel="stylesheet" href="stile_pagina_home.css">
        </head>
    <body>
        <?php
            session_start();
            include("check_login.inc");
            $nome = $_SESSION["nome_utente"];
            $cognome = $_SESSION["cognome_utente"];

            // Messaggio di errore
            $err_msg = "";
            if (isset($_SESSION["err_msg"])) {
                $err_msg = htmlspecialchars($_SESSION["err_msg"]);
                unset($_SESSION["err_msg"]);   // si mostra una volta sola
            }
        ?>

        <!-- Barra di Navigazione con logo, link operazioni account e logout -->
        <nav class="navbar navbar-expand-lg fixed-top app-navbar">
            <div class="container-fluid">

                <a class="navbar-brand m-0" href="home.php">
                    <img src="logo.png" alt="UniConnect" class="navbar-logo">
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipale" aria-controls="menuPrincipale" aria-expanded="false" aria-label="Apri il menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipale">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link-account text-decoration-none" href="operazioni_account/visualizzazione_account.php">
                                <i class="bi bi-person-circle fs-5"></i>Account
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-logout text-decoration-none" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>

        <!-- Messaggio di errore: box al centro della pagina -->
        <?php if ($err_msg != "") { ?>
            <div class="alert fade show overlay-errore" role="alert">
                <div class="box-errore">
                    <div class="corpo-errore">
                        <i class="bi bi-exclamation-triangle-fill icona-errore"></i>
                        <div class="testo-errore">
                            <h5>Attenzione:</h5>
                            <p><?php echo $err_msg; ?></p>
                        </div>
                    </div>
                    <div class="azioni-errore">
                        <button type="button" class="btn-chiudi-errore" data-bs-dismiss="alert">Chiudi</button>
                    </div>
                </div>
            </div>
        <?php } ?>

        <div class="container app-container pagina-home">

        <!-- Benvenuto -->
        <div class="hero p-4 mb-4 shadow-sm">
            <h1 class="display-6 fw-bold mb-1">Ciao, <?php echo $nome . " " . $cognome; ?>!</h1>
            <p class="lead mb-0">Cosa vuoi fare oggi?</p>
        </div>

        <!-- Azioni -->
        <div class="row g-4 justify-content-center">

            <div class="col-12 col-md-6 col-lg-4">
                <a href="operazioni_lobby/form_lobby.php" class="card action-card h-100 shadow-sm text-center p-4">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-plus-circle"></i></div>
                    <h5 class="fw-semibold">Crea una Lobby</h5>
                    <p class="text-muted mb-0">Organizza una nuova lobby e invita gli altri studenti!</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="operazioni_lobby/visualizza_lobby_nuove.php" class="card action-card h-100 shadow-sm text-center p-4">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-person-plus"></i></div>
                    <h5 class="fw-semibold">Iscriviti a una Lobby</h5>
                    <p class="text-muted mb-0">Scopri le lobby disponibili e unisciti!</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="operazioni_lobby/visualizza_lobby_partecipate.php" class="card action-card h-100 shadow-sm text-center p-4">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="fw-semibold">Le mie Lobby</h5>
                    <p class="text-muted mb-0">Visualizza le lobby a cui partecipi</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="operazioni_lobby/visualizza_lobby_scadute.php" class="card action-card h-100 shadow-sm text-center p-4">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-clock-history"></i></div>
                    <h5 class="fw-semibold">Cronologia</h5>
                    <p class="text-muted mb-0">Rivedi le lobby scadute</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="recensione/visualizzazione_recensione.php" class="card action-card h-100 shadow-sm text-center p-4">
                    <div class="icon-circle mx-auto mb-3"><i class="bi bi-star"></i></div>
                    <h5 class="fw-semibold">Recensioni</h5>
                    <p class="text-muted mb-0">Leggi e gestisci le recensioni</p>
                </a>
            </div>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>