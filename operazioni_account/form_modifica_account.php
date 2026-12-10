<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<html>
   <head>
    <title>Modifica dati</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
   <body>
      <h3><div align="center">Modifica i tuoi dati personali</div></h3>
      
      <?php
        
        include("../connessione_db.inc");
        
        $email = $_SESSION['email_utente'];
        $sql = "SELECT * FROM utente WHERE email='$email'";
        $result = $conn->query($sql);
        $row = mysqli_fetch_array($result);
        $nome = $_SESSION['nome_utente'];
        $cognome = $_SESSION['cognome_utente'];
        $eta = $row['eta'];
        $corso = $row['corso'];
        
      ?>
      
      <div class="container">
      <form action="modifica_account.php" method="post">

      <div class="form-group">
         <label for="email">Indirizzo e-mail</label>
         <input type="text" class="form-control" name="email" placeholder="Inserire indirizzo e-mail" value="<?php echo $email;?>" disabled>
      </div>

    <div class="form-group">
         <label for="password">Password</label>
         <input type="password" class="form-control" name="password" id="password" placeholder="Inserire password" value="<?php echo $password;?>" required>
         <small>La password deve avere almeno 8 caratteri, una lettere maiuscola ed una minuscola, un numero e un carattere speciale.</small>
         <br>
         <input type="checkbox" onclick="showPassword()">Mostra password
       </div>

      <div class="form-group">
         <label for="nome">Nome</label>
         <input type="text" class="form-control" name="nome" placeholder="Inserire nome" value="<?php echo $nome;?>" required>
      </div>

      <div class="form-group">
         <label for="cognome">Cognome</label>
         <input type="text" class="form-control" name="cognome" placeholder="Inserire cognome" value="<?php echo $cognome;?>" required>
      </div>

      <div class="form-group">
         <label class="active" for="eta">Età</label>
         <input type="int" id="eta" name="eta" value="<?php echo $eta;?>" required>
      </div>

      <div class="form-group">
         <label for="corso">Corso di studi</label>
         <input type="text" class="form-control" name="corso" placeholder="Inserire corso di studi" value="<?php echo $corso;?>" required>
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
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-warning">Modifica</button>
            </td>
            <td>
                <div align="right">
                    <a class="btn btn-danger" href="../home.php">Torna indietro</a>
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