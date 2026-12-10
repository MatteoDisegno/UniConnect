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
  
  <body>
    <h2><div align="center">Visualizzazione dati</div></h2>
    <table class="table">
      <thead>
       <tr>
        <td>Email</td>
        <td>Nome</td>
        <td>Cognome</td>
        <td>Età</td>
        <td>Corso di Studi</td>
       </tr>
      </thead>
      <tbody>   
    
    <?php        
     $email = $_SESSION["email_utente"];

     $sql = "SELECT * FROM utente WHERE email = '$email'";
     $result = $conn->query($sql);
     $row = $result->fetch_assoc();

     $nome = $row['nome'];
     $cognome = $row['cognome'];
     $eta = $row['eta'];
     $corso = $row['corso'];
    ?>
    <tr>     
      <td><?php echo $email; ?></td>     
      <td><?php echo $nome; ?></td>   
      <td><?php echo $cognome; ?></td>   
      <td><?php echo $eta; ?></td> 
      <td><?php echo $corso; ?></td>                                          
    </tr>       
      </tbody>   
    </table>
      
    <a class="btn btn-secondary" style="font-size:15px;" href="../home.php" role="button">Torna indietro</a>
    <a class="btn btn-warning" style="font-size:15px;" href="form_modifica_account.php" role="button">Modifica</a>
    <a class="btn btn-danger" style="font-size:15px;" href="avviso_elimina_account.php" role="button">Elimina</a>
  </body>

</html>
