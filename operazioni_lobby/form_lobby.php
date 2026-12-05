<?php
 session_start();
 include("../connessione_db.inc");

?>

<html>
   <head>
    <title>Lobby Home</title>
    <meta charset="UTF-8"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   </head>
   
   <body>
      <h3 class="text-center mt-4"> Crea la tua Lobby </h3>
      
      <!-- <?php
       //session_start();
        /*if(isset($_GET["msg"])){
            echo "<div align='center'>";
            echo "<h3 color='red'>" . $_GET["msg"] . "</h3>";
            echo "</div>";
        }
      */ ?> -->
      
      <div class="container">
      <form action="crea_lobby.php" method="post">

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
         <label for="capienza">Capienza</label>
         <input type="int" class="form-control" name="capienza" placeholder="Inserire capienza" required>
      </div>  

      <div class="form-group">
         <label for="luogo">Luogo</label>
         <input type="text" class="form-control" name="luogo" placeholder="Inserire luogo" required>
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
                     <a class="btn btn-danger" href="../index.php">Torna indietro</a>
               </div>
            </td>
         </tr>
      </table>

      <br><br>
      
      </form>
      </div>
   </body>
</html>