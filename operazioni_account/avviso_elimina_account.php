<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cancella Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_elimina_account.css">
</head>
<body>

    <header class="barra py-3 px-4 d-flex align-items-center justify-content-between">
        <a href="../home.php"><img src="../logo.png" alt="UniConnect" height="48"></a>
    </header>

    <main class="container py-5">
        <div class="avviso mx-auto text-center">

            <div class="icona-allarme mx-auto mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <h1 class="h3 fw-bold">Vuoi davvero cancellare l'account?</h1>
            <p class="text-muted mb-4">
                Questa azione è irreversibile: tutti i tuoi dati verranno eliminati.
            </p>

            <div class="d-grid gap-2">
                <a href="visualizzazione_account.php" class="btn btn-pieno">
                    <i class="bi bi-arrow-left me-2"></i>Annulla
                </a>
                <a href="eliminazione_account.php" class="btn btn-elimina">
                    <i class="bi bi-trash me-2"></i>Cancella l'account
                </a>
            </div>

        </div>
    </main>

</body>
</html>