<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");

    include("../connessione_db.inc");

?>
<html>

  <head>
     <title>Menù</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">  
  </head>
  
  <body class="bg-light">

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

    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">

          <div class="card shadow-sm">
            <div class="card-header text-center">
              <h4 class="mb-0"><i class="bi bi-person-circle"></i> Visualizzazione dati</h4>
            </div>

            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Email</span>
                <span><?php echo $email; ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Nome</span>
                <span><?php echo $nome; ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Cognome</span>
                <span><?php echo $cognome; ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Età</span>
                <span><?php echo $eta; ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Corso di Studi</span>
                <span><?php echo $corso; ?></span>
              </li>
            </ul>

            <div class="card-footer d-flex justify-content-between">
              <a class="btn btn-secondary" style="font-size:15px;" href="../home.php" role="button">Torna indietro</a>
              <div>
                <a class="btn btn-info" style="font-size:15px;" href="form_cambio_password.php" role="button">Cambia Password</a> 
                <a class="btn btn-warning" style="font-size:15px;" href="form_modifica_account.php" role="button">Modifica Account</a>
                <a class="btn btn-danger" style="font-size:15px;" href="avviso_elimina_account.php" role="button">Elimina Account</a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </body>

</html>