<html>
   <head>
    <title>Registrazione</title>
    <meta charset="UTF-8"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   </head>
   
   <body>
      <h3 class="text-center mt-4"> Registrati al nostro sito </h3>
      
      <!-- <?php
       session_start();
        /*if(isset($_GET["msg"])){
            echo "<div align='center'>";
            echo "<h3 color='red'>" . $_GET["msg"] . "</h3>";
            echo "</div>";
        }
      */ ?> -->
      
      <div class="container">
      <form action="check_registrazione.php" method="post">

      <div class="form-group">
         <label for="email">Indirizzo e-mail</label>
         <input type="text" class="form-control" name="email" placeholder="Inserire indirizzo e-mail" required>
      </div>

      <?php
      //TO DO: aggiustare TUTTA la grafica
         if(isset($_GET["err_msg"])){
               $contenuto = $_GET["err_msg"];
               $messaggio = "
               <div class='alert alert-danger mt-3 text-center d-flex align-items-center justify-content-center' role='alert' style='width: fit-content; max-width: 90%;'>
                  <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
               </div>
               ";
               echo $messaggio;
         }
      ?>

      <div class="form-group">
         <label for="password">Password</label>
         <input type="password" class="form-control" name="password" id="password" placeholder="Inserire password" required>
         <div class="alert alert-success py-1 px-2 mt-2 mb-2 small" role="alert" style="width: fit-content; max-width: 100%;">
            La password deve avere almeno 8 caratteri dei quali almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale.
         </div>
         <input type="checkbox" onclick="showPassword()">Mostra password
      </div>

      <?php
      //TO DO: aggiustare TUTTA la grafica
         if(isset($_GET["msg"])){
               $contenuto = $_GET["msg"];
               $messaggio = "
               <div class='alert alert-danger mt-3 text-center d-flex align-items-center justify-content-center' role='alert' style='width: fit-content; max-width: 90%;'>
                  <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
               </div>
               ";
               echo $messaggio;
         }
      ?>

      <div class="form-group">
         <label for="nome">Nome</label>
         <input type="text" class="form-control" name="nome" placeholder="Inserire nome" required>
      </div>

      <div class="form-group">
         <label for="cognome">Cognome</label>
         <input type="text" class="form-control" name="cognome" placeholder="Inserire cognome" required>
      </div>

      <div class="form-group">
         <label for="eta">Età</label>
         <input type="int" class="form-control" name="eta" placeholder="Inserire età" required>
      </div>

      <div class="mb-3">
         <label for="corso">Corso di studi</label>
         <input type="text" class="form-control" name="corso" placeholder="Inserire corso di studi" required>
      </div>
    
      <table width="100%">
        <tr>
            <td>
               <button type="reset" class="btn btn-secondary">Reset</button>
               <button type="submit" class="btn btn-primary">Registrati!</button>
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
   <script>
   function showPassword() {
      var x = document.getElementById("password");
      if (x.type === "password") {
      x.type = "text";
      } else {
       x.type = "password";
       }
   }
   
   /* function infoPassword(){
       alert("La password deve avere almeno 8 caratteri dei quali almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale!");
   } */
  </script>
</html>