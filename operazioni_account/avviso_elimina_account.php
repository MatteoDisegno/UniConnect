<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<!DOCTYPE html>
<html lang='it'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cancella Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_elimina_account.css">
</head>
    <body>

        <!-- Barra di navigazione (uguale alla home e pagina errore) -->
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
                            <a class="btn-logout text-decoration-none" href="../logout.php">
                                <i class="bi bi-box-arrow-right"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>

        <main class="container app-container py-4 py-lg-5 errore-pagina">
            <div class="errore-colonna">

                <div class="card errore-card text-center p-4 p-md-5">
                    <div class="icon-circle-errore mx-auto mb-4">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h1 class="h3 fw-bold mb-3">Vuoi davvero cancellare l'account?</h1>

                    <div class="errore-callout mb-4" role="alert">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <div class="callout-etichetta">Attenzione:</div>
                            <p class="callout-testo">Questa azione è irreversibile: tutti i tuoi dati verranno eliminati definitivamente.</p>
                        </div>
                    </div>

                    <div class="errore-azioni d-grid gap-2">
                        <a href="eliminazione_account.php" class="btn-elimina text-decoration-none">
                            <i class="bi bi-trash-fill"></i>Cancella l'account
                        </a>
                        <a href="visualizzazione_account.php" class="btn-viola text-decoration-none">
                            <i class="bi bi-arrow-left"></i>Annulla
                        </a>
                    </div>
                </div>

            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>