<?php
    session_start();
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_login.css?v=3">
    </head>
    <body class="pagina-login">
        <!-- Barra di navigazione fissa (solo logo) -->
        <nav class="navbar navbar-expand-lg fixed-top app-navbar">
            <div class="container-fluid">
                <a class="navbar-brand m-0" href="../index.php">
                    <img src="../logo.png" alt="UniConnect" class="navbar-logo">
                </a>
            </div>
        </nav>

        <main class="flex-grow-1 d-flex align-items-center justify-content-center px-3 py-4">
            <div class="card-login">
                <div class="text-center mb-4">
                    <div class="icona-login mx-auto mb-3">
                        <i class="bi bi-person-lock"></i>
                    </div>
                    <h1 class="titolo-login mb-0">Autenticati</h1>
                </div>

                <form action="controllo_login.php" method="post">

                    <?php
                        if(isset($_GET["err_msg"])){
                            $contenuto = htmlspecialchars($_GET["err_msg"]);
                            echo "
                            <div class='alert alert-danger errore-login d-flex align-items-center mx-auto' role='alert'>
                                <i class='bi bi-exclamation-triangle-fill me-2 flex-shrink-0'></i><span>$contenuto</span>
                            </div>
                            ";
                        }
                    ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i>Indirizzo e-mail
                        </label>
                        <input type="text" class="form-control" name="email" id="email" placeholder="es. m.rossi@studenti.poliba.it" required>
                    </div>

                    <div class="mb-4">
                        <label for="pw" class="form-label">
                            <i class="bi bi-lock"></i>Password
                        </label>
                        <input type="password" class="form-control mb-2" name="password" id="pw" placeholder="Inserire la password" required>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="mostra" onclick="showPassword()">
                            <label class="form-check-label small text-muted" for="mostra">Mostra password</label>
                        </div>
                    </div>

                    <!-- <div class="text-center" class="btn btn-primary">
                        <p>Non sei registrato? <a href="FormRegistrazione.php">Registrati!</a></p>
                        <p>Hai dimenticato la password? <a href="Email_cambio_password.html">Cambia password</a></p>
                    </div> -->

                    <button type="submit" class="btn-login btn-pieno border-0 w-100 mb-2">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Invia
                    </button>
                    <a class="btn-login btn-contorno text-decoration-none w-100" href="../index.php">
                        <i class="bi bi-arrow-left me-2"></i>Torna indietro
                    </a>
                </form>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function showPassword() {
                var x = document.getElementById("pw");
                if (x.type === "password") {
                    x.type = "text";
                } else {
                    x.type = "password";
                }
            }
        </script>
    </body>
</html>