<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conferma account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow-sm w-100" style="max-width: 420px;">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <i class="bi bi-envelope-check text-primary" style="font-size: 3rem;"></i>
                    <h1 class="h3 mt-2">Sei veramente tu?</h1>
                    <p class="text-muted mb-0">
                        Inserisci il codice di conferma che ti abbiamo inviato via mail.
                    </p>
                </div>

                <?php if (isset($_GET["err_msg"])): ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($_GET["err_msg"]); ?>
                    </div>
                <?php endif; ?>

                <form action="aggiunta_account.php" method="post">
                    <div class="mb-4">
                        <label for="codice" class="form-label">Codice di verifica</label>
                        <input type="text" class="form-control form-control-lg text-center"
                               id="codice" name="codice_inserito"
                               placeholder="Es. 123456" required autofocus>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Registrati!</button>
                        <a class="btn btn-outline-danger" href="form_registrazione.php">Annulla tutto</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>
</html>