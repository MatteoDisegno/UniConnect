<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cancella Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow text-center" style="max-width: 450px;">
            <div class="card-body p-4">

                <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>

                <h1 class="h3 mt-3">Vuoi davvero cancellare l'account?</h1>
                <p class="text-muted">
                    Questa azione è irreversibile: tutti i tuoi dati verranno eliminati.
                </p>

                <div class="d-grid gap-2 mt-4">
                    <a href="eliminazione_account.php" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Cancella l'account
                    </a>
                    <a href="visualizzazione_account.php" class="btn btn-outline-secondary">
                        Annulla
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>