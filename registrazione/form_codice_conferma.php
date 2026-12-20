<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Conferma account - UniConnect</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_codice_verifica.css">
    </head>
    <body>

        <!-- Barra di navigazione fissa -->
        <nav class="navbar navbar-expand-lg fixed-top app-navbar">
            <div class="container-fluid">
                <a class="navbar-brand m-0" href="../index.php">
                    <img src="../logo.png" alt="UniConnect" class="navbar-logo" height="48">
                </a>
            </div>
        </nav>

        <div class="container py-4">

            <!-- BANNER -->
            <div class="banner text-center p-4 mb-4">
                <h1 class="h2 fw-bold mb-1">Sei veramente tu?</h1>
                <p class="mb-0">Un ultimo passo per completare la registrazione</p>
            </div>

            <!-- CARD -->
            <div class="card card-conferma shadow-sm mx-auto" style="max-width: 460px;">
                <div class="card-body p-4 text-center">

                    <div class="icona-cerchio mb-3">
                        <i class="bi bi-envelope-check"></i>
                    </div>

                    <h2 class="h4 fw-semibold">Controlla la tua email</h2>
                    <p class="text-muted mb-4">
                        Inserisci il codice di conferma inviato all'indirizzo fornito
                    </p>

                    <?php if (isset($_GET["err_msg"])): ?>
                        <div class="alert alert-danger errore d-inline-flex align-items-center justify-content-center text-center mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 flex-shrink-0"></i>
                            <span><?php echo htmlspecialchars($_GET["err_msg"]); ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="aggiunta_account.php" method="post">
                        <div class="mb-4 text-start">
                            <label for="codice" class="form-label">Codice di verifica</label>
                            <input type="text" class="form-control form-control-lg text-center rounded-4"
                                id="codice" name="codice_inserito"
                                placeholder="Es. 123456" required autofocus>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-viola">
                                <i class="bi bi-check-circle me-2"></i>Conferma
                            </button>
                            <a class="btn btn-rosa text-decoration-none" href="form_registrazione.php">
                                <i class="bi bi-x-circle me-2"></i>Annulla tutto
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </body>
</html>