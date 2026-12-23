<?php
   include("../check_login.inc");
   include("../connessione_db.inc");
   include("funzioni_controlli.php");

   $email_utente = $_SESSION['email_utente'];

   $num_lobby_attive = num_lobby_attive_utente($email_utente, $conn);
   if($num_lobby_attive >= 3){
      $_SESSION["err_msg"] = "Puoi partecipare al massimo a 3 Lobby contemporaneamente!";
      header("Location: ../home.php");
      exit();
   }

   $num_questionari = num_questionari_utente($email_utente, $conn);
   if($num_questionari > 0){
      $_SESSION["err_msg"] = "Per partecipare ad altre Lobby devi compilare tutti i questionari di gradimento delle Lobby archiviate!";
      header("Location: ../home.php?");
      exit();
   }

?>

<!DOCTYPE html>
<html lang='it'>
   <head>
      <title>Crea Lobby</title>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      <link rel="stylesheet" href="stile_form_lobby.css">
   </head>
   
   <body>
      <!-- Barra di navigazione (uguale alla home) -->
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
                     <a class="nav-link-account text-decoration-none" href="../operazioni_account/visualizzazione_account.php">
                        <i class="bi bi-person-circle fs-5"></i>Account
                     </a>
                  </li>
                  <li class="nav-item">
                     <a class="btn-logout text-decoration-none" href="../logout.php">
                        <i class="bi bi-box-arrow-right"></i>Logout
                     </a>
                  </li>
               </ul>
            </div>

         </div>
      </nav>

      <div class="container app-container pt-3 pb-4 pt-lg-4 pb-lg-5">
         <div class="form-colonna">

            <!-- Intestazione pagina -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
               <div>
                  <h1 class="h2 fw-bold mb-1">Crea la tua Lobby</h1>
                  <p class="text-muted mb-0">Compila i dettagli e organizza un nuovo incontro!</p>
               </div>
               <a href="../home.php" class="btn-indietro text-decoration-none">
                  <i class="bi bi-arrow-left"></i>Torna alla Home
               </a>
            </div>

            <div class="card form-card">

               <div class="form-testata">
                  <h2 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Nuova Lobby</h2>
               </div>

               <?php
                  if(isset($_GET["err_msg_code"])){
                     $codice = $_GET["err_msg_code"];
                     switch($codice){
                        case 1:
                           $contenuto = "La capienza della lobby non può essere inferiore a 3!";
                           break;
                        case 2:
                           $contenuto = "La capienza della lobby non può essere maggiore di 25!";
                           break;
                        case 3:
                           $contenuto = "Non puoi programmare una Lobby nel passato!";
                           break;
                        case 4:
                           $contenuto = "Non puoi programmare una Lobby con più di 7 giorni di anticipo!";
                           break;
                        case 5:
                           $contenuto = "Stai provando ad aggiungere una Lobby in cui l'orario di fine è già passato!";
                           break;
                        case 6:
                           $contenuto = "La Lobby inserita finisce prima ancora che sia iniziata!";
                           break;
                        case 7:
                           $contenuto = "La durata minima delle Lobby è di almeno 10 minuti!";
                           break;
                        case 8:
                           $contenuto = "Stai già partecipando ad una Lobby in questa data nella stessa fascia oraria!";
                           break;
                        default:
                           $contenuto = "Ops...qualcosa è andato storto!";
                     }
               ?>
                  <div class="alert alert-danger errore d-flex align-items-center mx-auto mb-0" role="alert">
                     <i class="bi bi-exclamation-triangle-fill me-2 flex-shrink-0"></i>
                     <span><?php echo $contenuto; ?></span>
                  </div>
               <?php } ?>

               <form action="inserimento_lobby.php" method="post">

                  <div class="card-body">
                     <div class="row g-3">

                        <div class="col-12">
                           <label for="titolo" class="form-label"><i class="bi bi-type"></i>Titolo</label>
                           <input type="text" class="form-control" id="titolo" name="titolo" placeholder="Inserire titolo" required>
                        </div>

                        <div class="col-12">
                           <label for="descrizione" class="form-label"><i class="bi bi-card-text"></i>Descrizione</label>
                           <input type="text" class="form-control" id="descrizione" name="descrizione" placeholder="Inserire descrizione" required>
                        </div>

                        <div class="col-12 col-md-6">
                           <label for="categoria" class="form-label"><i class="bi bi-tag-fill"></i>Tipo di Lobby</label>
                           <select class="form-select" id="categoria" name="categoria" required>
                              <option value="" disabled selected>-- Seleziona --</option>
                              <option value="gruppo di lavoro">Gruppo di lavoro</option>
                              <option value="svago">Svago</option>
                              <option value="pranzo">Pranzo</option>
                           </select>
                        </div>

                        <div class="col-12 col-md-6">
                           <label for="capienza" class="form-label"><i class="bi bi-people-fill"></i>Capienza <small>(compresa tra 3 e 25)</small></label>
                           <input type="number" class="form-control" id="capienza" min="3" max="25" name="capienza" placeholder="Inserire capienza" required>
                        </div>

                        <div class="col-12">
                           <label for="luogo" class="form-label"><i class="bi bi-geo-alt-fill"></i>Luogo</label>
                           <input type="text" class="form-control" id="luogo" name="luogo" placeholder="Inserire luogo all'interno del campus universitario" required>
                        </div>

                        <div class="col-12 col-md-4">
                           <label for="data" class="form-label"><i class="bi bi-calendar-event-fill"></i>Data</label>
                           <input type="date" class="form-control" id="data" name="data" required>
                        </div>

                        <div class="col-6 col-md-4">
                           <label for="ora_inizio" class="form-label"><i class="bi bi-clock-fill"></i>Ora di inizio</label>
                           <input type="time" class="form-control" id="ora_inizio" name="ora_inizio" required>
                        </div>

                        <div class="col-6 col-md-4">
                           <label for="ora_fine" class="form-label"><i class="bi bi-clock-history"></i>Ora di fine</label>
                           <input type="time" class="form-control" id="ora_fine" name="ora_fine" required>
                        </div>

                     </div>
                  </div>

                  <!-- Azioni -->
                  <div class="card-footer border-0 d-flex justify-content-between flex-wrap gap-2">
                     <button type="reset" class="btn-outline-viola"><i class="bi bi-arrow-counterclockwise"></i>Reset</button>
                     <button type="submit" class="btn-viola"><i class="bi bi-check2-circle"></i>Crea</button>
                  </div>

               </form>

            </div>

         </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
   </body>
</html>