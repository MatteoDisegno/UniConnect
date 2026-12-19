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
    <title>Modifica password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_cambio_password.css">
   </head>
   <body>

      <header class="barra py-3 px-4 d-flex align-items-center justify-content-between">
        <a href="../home.php"><img src="../logo.png" alt="UniConnect" height="48"></a>
        <a class="btn-logout text-decoration-none" href="../logout.php">
          <i class="bi bi-box-arrow-right"></i>Logout</a>
      </header>

      <main class="container py-4">
        <div class="riquadro mx-auto">

          <div class="testata text-center p-4">
            <h1 class="h3 fw-bold mb-0"><i class="bi bi-key me-2"></i>Modifica la tua password</h1>
          </div>

          <form action="cambio_password.php" method="post" class="p-4">

            <div class="mb-3">
              <label for="password_attuale" class="form-label">Password attuale</label>
              <input type="password" class="form-control" name="password_attuale" id="password_attuale" placeholder="Inserire password attuale" required>
            </div>

            <?php
              if(isset($_GET["msg_err"])){
                  $contenuto = $_GET["msg_err"];
                  $messaggio = "
                  <div class='alert alert-danger errore mt-3 mb-0 d-flex align-items-center' role='alert'>
                      <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                  </div>
                  ";
                  echo $messaggio;
              }
            ?>

            <div class="mb-3">
              <label for="password" class="form-label">Nuova Password</label>
              <input type="password" class="form-control" name="password" id="password" placeholder="Inserire nuova password" required>
              <div class="form-text mb-2">La password deve avere almeno 8 caratteri, una lettere maiuscola ed una minuscola, un numero e un carattere speciale.</div>
              <input type="checkbox" class="form-check-input me-1" id="mostra" onclick="showPassword()">
              <label for="mostra">Mostra password</label>
            </div>

            <?php
              if(isset($_GET["msg_pw"])){
                  $contenuto = $_GET["msg_pw"];
                  $messaggio = "
                  <div class='alert alert-danger errore mt-3 mb-0 d-flex align-items-center' role='alert'>
                      <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                  </div>
                  ";
                  echo $messaggio;
              }
            ?>

            <div class="mb-3">
              <label for="password_ripetuta" class="form-label">Conferma Password</label>
              <input type="password" class="form-control" name="password_ripetuta" id="password_ripetuta" placeholder="Conferma nuova password" required>
            </div>

            <?php
              if(isset($_GET["msg_conf"])){
                  $contenuto = $_GET["msg_conf"];
                  $messaggio = "
                  <div class='alert alert-danger errore mt-3 mb-0 d-flex align-items-center' role='alert'>
                      <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                  </div>
                  ";
                  echo $messaggio;
              }
            ?>

            <button type="submit" class="btn btn-pieno w-100 mt-4 mb-2">Invia</button>
            <div class="d-flex gap-2">
              <button type="reset" class="btn btn-contorno flex-fill">Reset</button>
              <a class="btn btn-grigio flex-fill" href="visualizzazione_account.php"><i class="bi bi-arrow-left me-2"></i>Torna indietro</a>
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
   </body>
</html>