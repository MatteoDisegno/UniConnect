<?php
    session_start();
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registrazione</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_registrazione.css">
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

        <main class="container flex-grow-1 d-flex align-items-center justify-content-center py-4">
            <div class="card-form">
                <div class="text-center mb-4">
                    <div class="icona-registrazione mx-auto mb-3">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h1 class="titolo-registrazione mb-0">Registrati al nostro sito</h1>
                </div>

                <form action="check_registrazione.php" method="post">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i>Indirizzo e-mail
                            </label>
                            <input type="text" class="form-control" name="email" id="email" placeholder="es. m.rossi@studenti.poliba.it" required>
                        </div>

                        <?php
                            if(isset($_GET["err_msg"])){
                                $contenuto = htmlspecialchars($_GET["err_msg"]);
                                echo "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2 flex-shrink-0'></i><span>$contenuto</span>
                                    </div>
                                </div>
                                ";
                            }

                            if(isset($_GET["msg_dom"])){
                                $contenuto = htmlspecialchars($_GET["msg_dom"]);
                                echo "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center text-start' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-3 flex-shrink-0'></i><span>$contenuto</span>
                                    </div>
                                </div>
                                ";
                            }
                        ?>

                        <div class="col-12">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i>Password
                            </label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Inserire password" required>
                            <div class="form-text d-flex align-items-center gap-2 mt-2 mb-2">
                                <i class="bi bi-info-circle text-danger flex-shrink-0"></i>
                                <span>La password deve avere almeno 8 caratteri dei quali almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale.</span>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="mostra" onclick="showPassword()">
                                <label class="form-check-label small text-muted" for="mostra">Mostra password</label>
                            </div>
                        </div>

                        <?php
                            if(isset($_GET["msg"])){
                                $contenuto = htmlspecialchars($_GET["msg"]);
                                echo "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2 flex-shrink-0'></i><span>$contenuto</span>
                                    </div>
                                </div>
                                ";
                            }
                        ?>

                        <div class="col-md-6">
                            <label for="nome" class="form-label">
                                <i class="bi bi-person"></i>Nome
                            </label>
                            <input type="text" class="form-control" name="nome" id="nome" placeholder="Inserire nome" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cognome" class="form-label">
                                <i class="bi bi-person-vcard"></i>Cognome
                            </label>
                            <input type="text" class="form-control" name="cognome" id="cognome" placeholder="Inserire cognome" required>
                        </div>

                        <div class="col-md-4">
                            <label for="eta" class="form-label">
                                <i class="bi bi-cake2"></i>Età
                            </label>
                            <input type="number" class="form-control" name="eta" id="eta" placeholder="Inserire età" required>
                        </div>

                        <div class="col-md-8">
                            <label for="corso" class="form-label">
                                <i class="bi bi-mortarboard"></i>Corso di studi
                            </label>
                            <input type="text" class="form-control" name="corso" id="corso" placeholder="Inserire corso di studi" required>
                        </div>

                        <?php
                            if(isset($_GET["msg_eta"])){
                                $contenuto = htmlspecialchars($_GET["msg_eta"]);
                                echo "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2 flex-shrink-0'></i><span>$contenuto</span>
                                    </div>
                                </div>
                                ";
                            }
                        ?>
                    </div>

                    <button type="submit" class="btn btn-pieno w-100 mt-4 mb-2">
                        <i class="bi bi-person-check me-2"></i>Registrati!
                    </button>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="reset" class="btn btn-contorno flex-fill">
                            <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                        </button>
                        <a class="btn btn-rosso flex-fill text-center text-decoration-none" href="../index.php">
                            <i class="bi bi-arrow-left me-2"></i>Torna indietro
                        </a>
                    </div>
                </form>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function showPassword() {
                var x = document.getElementById("password");
                if (x.type === "password") {
                    x.type = "text";
                } else {
                    x.type = "password";
                }
            }
        </script>
    </body>
</html>