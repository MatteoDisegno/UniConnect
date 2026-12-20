<?php
  session_start();
  include("../connessione_db.inc");

  if (!isset($_SESSION['email_utente']) || empty($_SESSION['email_utente'])) {
    echo "Errore: nessuna email trovata in sessione!";
    exit();
  }

 //Sanitizzazione messaggio di "Recensione" 
  $recensione = trim($_POST['recensione'] ?? '');
  $lunghezza = mb_strlen($recensione, 'UTF-8');

  if ($lunghezza === 0 || $lunghezza > 750) {
      header("Location: recensione.php");
      exit();
  }
  
  $data_recensione = date('Y-m-d');
  $ora_recensione = date('H:i:s');

  $email = $_SESSION['email_utente'];

  $sql = "INSERT INTO recensione (recensione, data_recensione, ora_recensione, email) VALUES (?, ?, ?, ?)";

  $result = $conn->execute_query($sql,[$recensione, $data_recensione, $ora_recensione, $email]);

  if ($result) {
    $conn->close();
    header("Location: visualizzazione_recensione.php");
    exit();
  } else {
      echo "Errore SQL: " . $conn->error;
      $conn->close();
  }
  

?>