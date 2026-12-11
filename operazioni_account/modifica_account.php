<?php

if(session_status()==PHP_SESSION_NONE){
  session_start();
}
include("../check_login.inc");
include("../connessione_db.inc");

$nome = $conn ->real_escape_string($_POST['nome']);
$cognome = $conn ->real_escape_string($_POST['cognome']);
$eta = $conn ->real_escape_string($_POST['eta']);
$corso = $conn ->real_escape_string($_POST['corso']);


$email = $_SESSION['email_utente'];

if($eta <= 0) {
    $msg = "Inserire età valida";
    header('Location: form_modifica_account.php?msg='.$msg);
    exit;
}

$sql = "UPDATE utente SET nome='$nome', cognome='$cognome', eta='$eta', corso='$corso' WHERE email='$email';";

$conn->query($sql);

$_SESSION["nome_utente"] = $nome;
$_SESSION["cognome_utente"] = $cognome;

header("Location: ../home.php");

?>