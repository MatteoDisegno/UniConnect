<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<html>
   <head>
    <title>Modifica password</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
   <body>
      <h3><div align="center">Modifica la tua password</div></h3>      
      
      <div class="container">
      <form action="cambio_password.php" method="post">

    <div class="form-group">
         <label for="password_attuale">Password attuale</label>
         <input type="password" class="form-control" name="password_attuale" id="password_attuale" placeholder="Inserire password attuale" required>
    </div>

    <div class="form-group">
         <label for="password">Nuova Password</label>
         <input type="password" class="form-control" name="password" id="password" placeholder="Inserire nuova password" required>
         <small>La password deve avere almeno 8 caratteri, una lettere maiuscola ed una minuscola, un numero e un carattere speciale.</small>
         <br>
         <input type="checkbox" onclick="showPassword()">Mostra password
    </div>

    <div class="form-group">
         <label for="password_ripetuta">Conferma Password</label>
         <input type="password" class="form-control" name="password_ripetuta" id="password_ripetuta" placeholder="Conferma nuova password" required>
    </div>

     <?php
        if(isset($_GET["msg"])){
            $contenuto = $_GET["msg"];
            $messaggio = "
            <div class='alert alert-danger mx-auto mt-3 text-center' role='alert' style='width: fit-content; max-width: 90%;'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
            </div>
            ";
            echo $messaggio;
        }
      ?> 
    <table width="100%">
        <tr>
            <td>
                <button type="reset" class="btn btn-light">Reset</button>
                <button type="submit" class="btn btn-success">Invia</button>
            </td>
            <td>
                <div align="right">
                    <a class="btn btn-secondary" href="visualizzazione_account.php">Torna indietro</a>
                </div>
            </td>
        </tr>
    </table>
    <br>
    <br>
      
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
   
   function infoPassword(){
       alert("La password deve avere almeno 8 caratteri, una lettere maiuscola ed una minuscola, un numero e un carattere speciale");
   }
  </script>
</html>