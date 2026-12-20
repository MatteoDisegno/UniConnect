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
    <title>Modifica password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_cambio_password.css">
   </head>
   <body>

      <!-- Barra di navigazione fissa (uguale alle altre pagine) -->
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

      <main class="container profilo-pagina">
        <div class="riquadro">

          <div class="testata text-center">
            <i class="bi bi-shield-lock"></i>
            <h1 class="h4 fw-bold mb-0">Modifica la tua password</h1>
          </div>

          <form action="cambio_password.php" method="post" class="p-4">

            <div class="mb-3">
              <label for="password_attuale" class="form-label">
                <i class="bi bi-lock"></i>Password attuale
              </label>
              <input type="password" class="form-control" name="password_attuale" id="password_attuale" placeholder="Inserire password attuale" required>
              <?php
                if(isset($_GET["msg_err"])){
                    $contenuto = htmlspecialchars($_GET["msg_err"]);
                    echo "
                    <div class='alert alert-danger errore mt-2 mb-0 d-flex align-items-center' role='alert'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                    </div>
                    ";
                }
              ?>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">
                <i class="bi bi-key"></i>Nuova Password
              </label>
              <input type="password" class="form-control" name="password" id="password" placeholder="Inserire nuova password" required>
              <div class="form-text d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-info-circle text-danger"></i>
                <span>La password deve avere almeno 8 caratteri, una lettera maiuscola e una minuscola, un numero e un carattere speciale.</span>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="mostra" onclick="showPassword()">
                <label class="form-check-label small text-muted" for="mostra">Mostra password</label>
              </div>
              <?php
                if(isset($_GET["msg_pw"])){
                    $contenuto = htmlspecialchars($_GET["msg_pw"]);
                    echo "
                    <div class='alert alert-danger errore mt-2 mb-0 d-flex align-items-center' role='alert'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                    </div>
                    ";
                }
              ?>
            </div>

            <div class="mb-3">
              <label for="password_ripetuta" class="form-label">
                <i class="bi bi-check2-circle"></i>Conferma Password
              </label>
              <input type="password" class="form-control" name="password_ripetuta" id="password_ripetuta" placeholder="Conferma nuova password" required>
              <?php
                if(isset($_GET["msg_conf"])){
                    $contenuto = htmlspecialchars($_GET["msg_conf"]);
                    echo "
                    <div class='alert alert-danger errore mt-2 mb-0 d-flex align-items-center' role='alert'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                    </div>
                    ";
                }
              ?>
            </div>

            <button type="submit" class="btn btn-pieno w-100 mt-3 mb-2">
              <i class="bi bi-check-lg me-2"></i>Aggiorna password
            </button>
            <div class="d-flex flex-column flex-sm-row gap-2">
              <button type="reset" class="btn btn-contorno flex-fill">
                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
              </button>
              <a class="btn btn-grigio flex-fill text-center text-decoration-none" href="visualizzazione_account.php">
                <i class="bi bi-arrow-left me-2"></i>Torna indietro
              </a>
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

        function infoPassword(){
          alert("La password deve avere almeno 8 caratteri, una lettere maiuscola ed una minuscola, un numero e un carattere speciale");
        }
      </script>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
   </body>
</html>