<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registrazione</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_registrazione.css">
    </head>
    <body>
        <header class="barra py-3 px-4">
            <a href="../index.php"><img src="../logo.png" alt="UniConnect" height="48"></a>
        </header>

        <main class="container py-4">
            <div class="card-form mx-auto">
                <h1 class="h2 fw-bold text-center mb-4">Registrati al nostro sito</h1>

                <form action="check_registrazione.php" method="post">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="email" class="form-label">Indirizzo e-mail</label>
                            <input type="text" class="form-control" name="email" id="email" placeholder="Inserire indirizzo e-mail" required>
                        </div>
                        <?php
                            if(isset($_GET["err_msg"])){
                                $contenuto = $_GET["err_msg"];
                                $messaggio = "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                                    </div>
                                </div>
                                ";
                                echo $messaggio;
                            }

                            if(isset($_GET["msg_dom"])){
                                $contenuto = $_GET["msg_dom"];
                                $messaggio = "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                                    </div>
                                </div>
                                ";
                                echo $messaggio;
                            }
                        ?>
                        <div class="col-12">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Inserire password" required>
                            <div class="form-text mb-2">La password deve avere almeno 8 caratteri dei quali almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale.</div>
                            <input type="checkbox" class="form-check-input me-1" id="mostra" onclick="showPassword()">
                            <label for="mostra">Mostra password</label>
                        </div>
                        <?php
                            if(isset($_GET["msg"])){
                                $contenuto = $_GET["msg"];
                                $messaggio = "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                                    </div>
                                </div>
                                ";
                                echo $messaggio;
                            }
                        ?>
                        <div class="col-md-6">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome" id="nome" placeholder="Inserire nome" required>
                        </div>
                        <div class="col-md-6">
                            <label for="cognome" class="form-label">Cognome</label>
                            <input type="text" class="form-control" name="cognome" id="cognome" placeholder="Inserire cognome" required>
                        </div>
                        <div class="col-md-4">
                            <label for="eta" class="form-label">Età</label>
                            <input type="int" class="form-control" name="eta" id="eta" placeholder="Inserire età" required>
                        </div>
                        <div class="col-md-8">
                            <label for="corso" class="form-label">Corso di studi</label>
                            <input type="text" class="form-control" name="corso" id="corso" placeholder="Inserire corso di studi" required>
                        </div>
                        <?php
                            if(isset($_GET["msg_eta"])){
                                $contenuto = $_GET["msg_eta"];
                                $messaggio = "
                                <div class='col-12'>
                                    <div class='alert alert-danger errore mb-0 d-flex align-items-center' role='alert'>
                                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                                    </div>
                                </div>
                                ";
                                echo $messaggio;
                            }
                        ?>
                    </div>

                    <button type="submit" class="btn btn-pieno w-100 mt-4 mb-2">Registrati!</button>
                    <div class="d-flex gap-2">
                        <button type="reset" class="btn btn-contorno flex-fill">Reset</button>
                        <a class="btn btn-rosso flex-fill" href="../index.php">Torna indietro</a>
                    </div>
                </form>
            </div>
        </main>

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