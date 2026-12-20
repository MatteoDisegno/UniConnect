<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");

    include("../connessione_db.inc");

?>
<!DOCTYPE html>
<html lang='it'>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menù</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_vis_account.css">
  </head>

  <body>

    <?php
     $email = $_SESSION["email_utente"];

     $sql = "SELECT * FROM utente WHERE email = ? ";
     $result = $conn->execute_query($sql,[$email]);
     $row = $result->fetch_assoc();

     $nome = $row['nome'];
     $cognome = $row['cognome'];
     $eta = $row['eta'];
     $corso = $row['corso'];
    ?>

    <!-- Barra di navigazione (uguale alla home e pagina errore) -->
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
      <div class="profilo">

        <div class="testata text-center">
          <i class="bi bi-person-circle"></i>
          <h1 class="h4 fw-bold mb-0">Visualizzazione dati</h1>
        </div>

        <ul class="list-unstyled px-4 py-2 mb-0">
          <li class="riga"><span><i class="bi bi-envelope"></i>Email</span><strong><?php echo htmlspecialchars($email); ?></strong></li>
          <li class="riga"><span><i class="bi bi-person"></i>Nome</span><strong><?php echo htmlspecialchars($nome); ?></strong></li>
          <li class="riga"><span><i class="bi bi-person-vcard"></i>Cognome</span><strong><?php echo htmlspecialchars($cognome); ?></strong></li>
          <li class="riga"><span><i class="bi bi-cake2"></i>Età</span><strong><?php echo htmlspecialchars($eta); ?></strong></li>
          <li class="riga"><span><i class="bi bi-mortarboard"></i>Corso di Studi</span><strong><?php echo htmlspecialchars($corso); ?></strong></li>
        </ul>

        <div class="p-4 pt-3">
          <div class="d-grid gap-2 d-sm-flex mb-3">
            <a class="btn btn-pieno flex-fill" href="form_modifica_account.php"><i class="bi bi-pencil me-2"></i>Modifica Account</a>
            <a class="btn btn-contorno flex-fill" href="form_cambio_password.php"><i class="bi bi-key me-2"></i>Cambia Password</a>
          </div>
          <div class="d-flex justify-content-between flex-wrap gap-2">
            <a class="btn btn-grigio" href="../home.php"><i class="bi bi-arrow-left me-2"></i>Torna indietro</a>
            <a class="btn btn-rosso" href="avviso_elimina_account.php"><i class="bi bi-trash me-2"></i>Elimina Account</a>
          </div>
        </div>

      </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>