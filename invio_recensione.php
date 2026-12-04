<?php
  session_start();
  include("connessione_db.inc");

  $recensione = $_POST['recensione'];
  
  $data_recensione = date('Y-m-d');
  $ora_recensione = date('H:i:s');

  $email = 'michelelorusso941@gmail.com'; //ovviamente ora è una costante

  $sql = "INSERT INTO recensione (recensione, data_recensione, ora_recensione, email) VALUES ('$recensione', '$data_recensione', '$ora_recensione', '$email')";

  $result = $conn->query($sql);

  header("Location: recensione.php");
  $conn->close();
  

?>