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
      <title>Modifica dati</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      <link rel="stylesheet" href="stile_modifica_account.css?v=2">
   </head>
   <body>

      <?php

        include("../connessione_db.inc");

        $email = $_SESSION['email_utente'];
        $sql = "SELECT * FROM utente WHERE email= ? ";
        $conn = $conn->execute_query($sql,[$email]);
        $row = mysqli_fetch_array($conn);
        $nome = $_SESSION['nome_utente'];
        $cognome = $_SESSION['cognome_utente'];
        $eta = $row['eta'];
        $corso = $row['corso'];

      ?>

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
            <i class="bi-person-gear"></i>
            <h1 class="h4 fw-bold mb-0">Modifica i tuoi dati personali</h1>
          </div>

          <form action="modifica_account.php" method="post" class="p-4">
            <div class="row g-3">

              <div class="col-12">
                <label for="email" class="form-label">
                  <i class="bi bi-envelope"></i>Indirizzo e-mail
                </label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Inserire indirizzo e-mail" value="<?php echo htmlspecialchars($email); ?>" disabled>
              </div>

              <div class="col-md-6">
                <label for="nome" class="form-label">
                  <i class="bi bi-person"></i>Nome
                </label>
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Inserire nome" value="<?php echo htmlspecialchars($nome); ?>" required>
              </div>

              <div class="col-md-6">
                <label for="cognome" class="form-label">
                  <i class="bi bi-person-vcard"></i>Cognome
                </label>
                <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Inserire cognome" value="<?php echo htmlspecialchars($cognome); ?>" required>
              </div>

              <div class="col-md-4">
                <label for="eta" class="form-label">
                  <i class="bi bi-cake2"></i>Età
                </label>
                <input type="number" class="form-control" id="eta" name="eta" value="<?php echo htmlspecialchars($eta); ?>" required>
              </div>

              <div class="col-md-8">
                <label for="corso" class="form-label">
                  <i class="bi bi-mortarboard"></i>Corso di studi
                </label>
                <input type="text" class="form-control" id="corso" name="corso" placeholder="Inserire corso di studi" value="<?php echo htmlspecialchars($corso); ?>" required>
              </div>

            </div>

            <?php
              if(isset($_GET["msg"])){
                  $contenuto = htmlspecialchars($_GET["msg"]);
                  echo "
                  <div class='alert alert-danger errore mt-3 mb-0 d-flex align-items-center' role='alert'>
                      <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                  </div>
                  ";
              }
            ?>

            <button type="submit" class="btn btn-pieno w-100 mt-4 mb-2">
              <i class="bi bi-check-lg me-2"></i>Salva modifiche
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

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
   </body>
</html>