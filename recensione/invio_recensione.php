<?php
  session_start();
  include("../connessione_db.inc");

  if (!isset($_SESSION['email_utente']) || empty($_SESSION['email_utente'])) {
    echo "Errore: nessuna email trovata in sessione!";
    exit();
  }

  $recensione = $_POST['recensione'];
  
  $data_recensione = date('Y-m-d');
  $ora_recensione = date('H:i:s');

  $email = $_SESSION['email_utente'];

  $sql = "INSERT INTO recensione (recensione, data_recensione, ora_recensione, email) VALUES ('$recensione', '$data_recensione', '$ora_recensione', '$email')";

  $result = $conn->query($sql);

  if ($result) {
    $conn->close();
    header("Location: recensione.php");
    exit();
  } else {
      echo "Errore SQL: " . $conn->error;
      $conn->close();
  }
  

?>