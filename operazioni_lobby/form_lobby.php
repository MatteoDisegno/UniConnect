<?php
   if(session_status()==PHP_SESSION_NONE){
      session_start();
   }
   include("../check_login.inc");
   //include("../connessione_db.inc");

?>

<html>
   <head>
      <title>Crea Lobby</title>
      <meta charset="UTF-8"> 
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   </head>
   
   <body>
      <h3 class="text-center mt-4"> Crea la tua Lobby </h3>
      
      <?php
         if(isset($_GET["err_msg_code"])){
            $codice = $_GET["err_msg_code"];
            switch($codice){
               case 1:
                  $contenuto = "La capienza della lobby non può essere più piccola di 5!";
                  break;
               case 2:
                  $contenuto = "La capienza della lobby non può essere più grande di 50!";
                  break;
               case 3:
                  $contenuto = "Non puoi programmare una Lobby nel passato!";
                  break;
               case 4:
                  $contenuto = "Non puoi programmare una Lobby oltre 7 giorni nel futuro!";
                  break;
               case 5:
                  $contenuto = "Stai provando ad aggiungere una Lobby già terminata!";
                  break;
               case 6:
                  $contenuto = "La Lobby inserita finisce prima ancora che sia iniziata!";
                  break;
               case 7:
                  $contenuto = "Le Lobby devono durare almeno 10 minuti!";
                  break;
               default:
                  $contenuto = "Qualcosa è andato storto!";
            }
            $messaggio = "
            <div class='alert alert-danger mt-3 text-center d-flex align-items-center justify-content-center' role='alert' style='width: fit-content; max-width: 90%;'>
            <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
            </div>
            ";
            echo $messaggio;
         }
      ?>
      
      <div class="container">
         <form action="inserimento_lobby.php" method="post">

            <div class="form-group">
               <label for="titolo">Titolo</label>
               <input type="text" class="form-control" name="titolo" placeholder="Inserire titolo" required>
            </div>

            <?php
            //TO DO: aggiustare TUTTA la grafica
            /* if(isset($_GET["err_msg"])){
                     $contenuto = $_GET["err_msg"];
                     $messaggio = "
                     <div class='alert alert-danger mt-3 text-center d-flex align-items-center justify-content-center' role='alert' style='width: fit-content; max-width: 90%;'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                     </div>
                     ";
                     echo $messaggio;
               } */
            ?>

            <div class="form-group">
               <label for="descrizione">Descrizione</label>
               <input type="text" class="form-control" name="descrizione" placeholder="Inserire descrizione" required>
            </div>

            <label for="categoria">Scegli il tipo di Lobby:</label>
               <select id="categoria" name="categoria" required>
               <option value="" disabled selected>-- Seleziona --</option>
               <option value="gruppo di lavoro">Gruppo di lavoro</option>
               <option value="svago">Svago</option>
               <option value="pranzo">Pranzo</option>
            </select>

            <div class="form-group">
               <label for="capienza">Capienza (Tra 5 e 50)</label>
               <input type="number" class="form-control" min="5" max="50" name="capienza" placeholder="Inserire capienza" required>
            </div>  

            <div class="form-group">
               <label for="luogo">Luogo</label>
               <input type="text" class="form-control" name="luogo" placeholder="Inserire luogo nel Politecnico" required>
            </div>

            <label for="data">Data:</label>
               <input type="date" id="data" name="data" required>
            <br>   

            <label for="ora_inizio">Ora di inizio:</label>
               <input type="time" id="ora_inizio" name="ora_inizio" required>

            <label for="ora_fine">Ora di fine:</label>
               <input type="time" id="ora_fine" name="ora_fine" required>

         
            <table width="100%">
            <tr>
                  <td>
                     <button type="reset" class="btn btn-secondary">Reset</button>
                     <button type="submit" class="btn btn-primary">Invia</button>
                  </td>
                  <td>
                     <div align="right">
                           <a class="btn btn-danger" href="../home.php">Torna indietro</a>
                     </div>
                  </td>
               </tr>
            </table>

            <br><br>
            
         </form>
      </div>
   </body>
</html>