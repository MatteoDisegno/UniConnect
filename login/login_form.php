<html>
  <head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
  <h3 class="text-center mt-4">Benvenuto</h3>

  <div class="container">
   <form action="controllo_login.php" method="post">

    <div class="form-group">
      <label for="email">Indirizzo e-mail</label>
      <input type="text" class="form-control" name="email">
    </div>

    <div class="mb-3">
      <label for="password">Password</label>
      <input type="password" class="form-control" name="password" id="pw">
      <input type="checkbox" onclick="showPassword()">Mostra password
      <?php
        session_start();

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
   </div>
    
    <table align="center" width="100%">
        <tr>
            <td>
                <button type="submit" class="btn btn-primary">Invia</button>
            </td>
            <td align="right">
                <a class="btn btn-danger" href="../index.php">Torna indietro</a>
            </td>
        </tr>
    </table>
    
    

    <!-- <div class="text-center" class="btn btn-primary">
      <p>Non sei registrato? <a href="FormRegistrazione.php">Registrati!</a></p>
      <p>Hai dimenticato la password? <a href="Email_cambio_password.html">Cambia password</a></p>
    </div> -->
 
    
   </form>
  </div>	
 </body>
  <script>
    function showPassword() {
       var x = document.getElementById("pw");
       if (x.type === "password") {
       x.type = "text";
       } else {
      x.type = "password";
      }
    }
  </script>
</html>
