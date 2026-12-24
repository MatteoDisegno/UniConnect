<?php
    include("../check_login.inc");
    if(isset($_GET["err_msg_code"])){
        $codice = $_GET["err_msg_code"];
    }else{
        header("Location: ../home.php");
        exit();
    }

    $titolo = "Accesso non consentito";
    switch($codice){
            case 1:
                $contenuto = "Tentativo illegale di inserzione di un messaggio in una Lobby a cui non partecipi";
                break;
            case 2:
                $contenuto = "Tentativo illegale di visualizzazione degli utenti di una Lobby a cui non partecipi";
                break;
            case 3:
                $contenuto = "Tentativo illegale di visualizzazione della chat di una Lobby a cui non partecipi";
                break;
            case 4:
                $contenuto = "Tentativo illegale di inserimento di un questionario in una lobby a cui non partecipi oppure non scaduta";
                break;
            case 5:
                $contenuto = "Tentativo illegale di inserimento di un valore non consentito nel questionario";
                break;
            case 6:
                $contenuto = "Tentativo illegale di valutazione di una una Lobby già valutata";
                break;
            case 7:
                $contenuto = "Tentativo illegale di inserzione di un messaggio in una Lobby scaduta";
                break;
            default:
                $titolo = "Si è verificato un errore";
                $contenuto = "Ops...qualcosa è andato storto!";
    }
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <title>Avviso errore</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous" /> 
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_pagina_errore.css">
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

        <div class="container app-container py-4 py-lg-5 errore-pagina">
                <div class="errore-colonna">

                    <div class="card errore-card text-center p-4 p-md-5">
                        <div class="icon-circle-errore mx-auto mb-4">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <h1 class="h3 fw-bold mb-3"><?php echo $titolo; ?></h1>

                        <div class="errore-callout mb-4" role="alert">
                            <i class="bi bi-info-circle-fill"></i>
                            <div>
                                <div class="callout-etichetta">Cosa è successo:</div>
                                <p class="callout-testo"><?php echo $contenuto; ?></p>
                            </div>
                        </div>

                        <div class="errore-azioni">
                            <a class="btn-viola text-decoration-none" href="../home.php">
                                <i class="bi bi-house-door-fill"></i>Torna alla Home
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>