<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_login.css">
    </head>
    <body class="pagina-login">
        <nav class="navbar barra">
            <div class="container-fluid">
                <a class="navbar-brand m-0" href="../index.php">
                    <img src="../logo.png" alt="UniConnect" class="navbar-logo" height="48">
                </a>
            </div>
        </nav>

        <main class="flex-grow-1 d-flex align-items-center justify-content-center px-3">
            <div class="card-login">
                <h1 class="titolo-login text-center mb-4">Autenticati</h1>

                <form action="controllo_login.php" method="post">

                    <div class="mb-3">
                        <label for="email" class="form-label">Indirizzo e-mail</label>
                        <input type="text" class="form-control" name="email" id="email">
                    </div>

                    <div class="mb-4">
                        <label for="pw" class="form-label">Password</label>
                        <input type="password" class="form-control mb-2" name="password" id="pw">
                        <input type="checkbox" class="form-check-input me-1" id="mostra" onclick="showPassword()">
                        <label for="mostra">Mostra password</label>
                        <?php
                            if(isset($_GET["err_msg"])){
                              $contenuto = $_GET["err_msg"];
                              $messaggio = "
                              <div class='alert alert-danger errore-login mt-3 mb-0 d-flex align-items-center' role='alert'>
                                <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                              </div>
                              ";
                              echo $messaggio;
                            }
                        ?>
                    </div>

                    <button type="submit" class="btn-login btn-pieno border-0 w-100 mb-3">Invia</button>
                    <a class="btn-login btn-contorno text-decoration-none w-100" href="../index.php">Torna indietro</a>
                </form>
            </div>
        </main>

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