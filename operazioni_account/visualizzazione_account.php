<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");

    include("../connessione_db.inc");

?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menù</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="stile_vis_account.css?v=2">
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

  <header class="barra py-3 px-4 d-flex align-items-center justify-content-between">
    <a href="../home.php"><img src="../logo.png" alt="UniConnect" height="48"></a>
    <a class="btn-logout text-decoration-none" href="../logout.php">
      <i class="bi bi-box-arrow-right"></i>Logout</a>
  </header>

    <main class="container py-4">
      <div class="profilo mx-auto">

        <div class="testata text-center p-4">
          <i class="bi bi-person-circle"></i>
          <h1 class="h3 fw-bold mb-0">Visualizzazione dati</h1>
        </div>

        <ul class="list-unstyled px-4 mb-0">
          <li class="riga"><span><i class="bi bi-envelope"></i>Email</span><strong><?php echo $email; ?></strong></li>
          <li class="riga"><span><i class="bi bi-person"></i>Nome</span><strong><?php echo $nome; ?></strong></li>
          <li class="riga"><span><i class="bi bi-person-vcard"></i>Cognome</span><strong><?php echo $cognome; ?></strong></li>
          <li class="riga"><span><i class="bi bi-cake2"></i>Età</span><strong><?php echo $eta; ?></strong></li>
          <li class="riga"><span><i class="bi bi-mortarboard"></i>Corso di Studi</span><strong><?php echo $corso; ?></strong></li>
        </ul>

        <div class="p-4">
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
  </body>
</html>