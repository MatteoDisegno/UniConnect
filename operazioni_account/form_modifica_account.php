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

      <header class="barra py-3 px-4 d-flex align-items-center justify-content-between">
        <a href="../home.php"><img src="../logo.png" alt="UniConnect" height="48"></a>
        <a class="btn-logout text-decoration-none" href="../logout.php">
          <i class="bi bi-box-arrow-right"></i>Logout</a>
      </header>

      <main class="container py-4">
        <div class="riquadro mx-auto">

          <div class="testata text-center p-4">
            <h1 class="h3 fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Modifica i tuoi dati personali</h1>
          </div>

          <form action="modifica_account.php" method="post" class="p-4">
            <div class="row g-3">

              <div class="col-12">
                <label for="email" class="form-label">Indirizzo e-mail</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Inserire indirizzo e-mail" value="<?php echo $email;?>" disabled>
              </div>

              <div class="col-md-6">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Inserire nome" value="<?php echo $nome;?>" required>
              </div>

              <div class="col-md-6">
                <label for="cognome" class="form-label">Cognome</label>
                <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Inserire cognome" value="<?php echo $cognome;?>" required>
              </div>

              <div class="col-md-4">
                <label for="eta" class="form-label">Età</label>
                <input type="int" class="form-control" id="eta" name="eta" value="<?php echo $eta;?>" required>
              </div>

              <div class="col-md-8">
                <label for="corso" class="form-label">Corso di studi</label>
                <input type="text" class="form-control" id="corso" name="corso" placeholder="Inserire corso di studi" value="<?php echo $corso;?>" required>
              </div>

            </div>

            <?php
              if(isset($_GET["msg"])){
                  $contenuto = $_GET["msg"];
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
   </body>
</html>